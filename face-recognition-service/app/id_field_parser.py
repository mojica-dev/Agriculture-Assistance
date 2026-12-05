import re
from datetime import datetime


DATE_PATTERNS = [
    r"\b\d{1,2}[/-]\d{1,2}[/-]\d{4}\b",
    r"\b\d{4}[/-]\d{1,2}[/-]\d{1,2}\b",
]

ID_NUMBER_LABELS = [
    "ID NO",
    "ID NUMBER",
    "CARD NO",
    "CARD NUMBER",
    "LICENSE NO",
    "PASSPORT NO",
]


def normalize_text(text: str) -> str:
    return re.sub(r"[ \t]+", " ", text.replace("\r", "\n")).strip()


def extract_dates(text: str) -> list[str]:
    dates = []

    for pattern in DATE_PATTERNS:
        dates.extend(re.findall(pattern, text, flags=re.IGNORECASE))

    return list(dict.fromkeys(dates))

def extract_philsys_number(text: str) -> str | None:
    matches = re.findall(
        r"(?<!\d)\d{4}-\d{4}-\d{4}(?!\d)",
        text
    )

    return matches[0] if len(matches) == 1 else None

def extract_labeled_value(text: str, labels: list[str]) -> str | None:
    for line in text.splitlines():
        normalized_line = line.strip()

        for label in labels:
            pattern = (
                r"(?i)\b"
                + re.escape(label)
                + r"\s*[:#-]?\s*(.+)"
            )

            match = re.search(pattern, normalized_line)

            if match:
                value = match.group(1).strip(" :-#")

                if value:
                    return value

    return None


def parse_id_fields(
    text: str,
    id_type: str | None = None
) -> dict:
    """
    Conservative OCR text parser.

    These are candidate values only. They must be reviewed
    and confirmed before being treated as identity information.
    """

    cleaned = normalize_text(text)
    dates = extract_dates(cleaned)

    full_name = extract_labeled_value(
        cleaned,
        ["FULL NAME", "NAME"]
    )

    birth_date = extract_labeled_value(
        cleaned,
        ["DATE OF BIRTH", "BIRTH DATE", "DOB"]
    )

    address = extract_labeled_value(
        cleaned,
        ["ADDRESS", "RESIDENCE"]
    )

    id_number = extract_labeled_value(
        cleaned,
        ID_NUMBER_LABELS
    )

    if not id_number and id_type == "national_id":
        id_number = extract_philsys_number(cleaned)

    expiration_date = extract_labeled_value(
        cleaned,
        ["DATE OF EXPIRY", "EXPIRATION DATE", "VALID UNTIL"]
    )

    # Use a date candidate only when no labeled date was found.
    # Do not guess which unlabeled date represents the birth date.
    if birth_date:
        birth_date = birth_date.split("  ")[0].strip()

    if expiration_date:
        expiration_date = expiration_date.split("  ")[0].strip()

    fields = {
        "full_name": full_name,
        "birth_date": birth_date,
        "address": address,
        "id_number": id_number,
        "expiration_date": expiration_date,
    }

    required_fields = [
        "full_name",
        "birth_date",
        "address",
        "id_number",
    ]

    missing_fields = [
        field for field in required_fields
        if not fields[field]
    ]

    return {
        "fields": fields,
        "detected_dates": dates,
        "missing_fields": missing_fields,
        "complete": len(missing_fields) == 0,
        "requires_manual_review": True,
    }
