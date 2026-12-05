import cv2
import pytesseract
from pytesseract import Output


# Windows Tesseract installation
pytesseract.pytesseract.tesseract_cmd = (
    r"C:\Program Files\Tesseract-OCR\tesseract.exe"
)


class OCRError(Exception):
    pass


def extract_text(image):
    """
    Extract readable English text from an ID image.

    This provides OCR results only. It does not establish
    document authenticity or validate the extracted identity.
    """

    try:
        if image is None or image.size == 0:
            raise OCRError("The submitted image is empty.")

        gray = cv2.cvtColor(image, cv2.COLOR_BGR2GRAY)

        # Enlarge small text to improve recognition.
        height, width = gray.shape
        if width < 1600:
            scale = 1600 / width
            gray = cv2.resize(
                gray,
                None,
                fx=scale,
                fy=scale,
                interpolation=cv2.INTER_CUBIC
            )

        # Recognize text directly from the grayscale image.
        data = pytesseract.image_to_data(
            gray,
            lang="eng",
            config="--oem 3 --psm 3",
            output_type=Output.DICT
        )

        words = []
        confidence_values = []

        for index, word in enumerate(data["text"]):
            word = word.strip()

            try:
                confidence = float(data["conf"][index])
            except (ValueError, TypeError):
                continue

            if word and confidence >= 0:
                words.append(word)
                confidence_values.append(confidence)

        if not words:
            return {
                "text": "",
                "word_count": 0,
                "readability_score": 0.0,
                "readable": False
            }

        extracted_text = " ".join(words)
        average_confidence = sum(confidence_values) / len(
            confidence_values
        )

        return {
            "text": extracted_text,
            "word_count": len(words),
            "readability_score": round(average_confidence, 2),
            "readable": average_confidence >= 40 and len(words) >= 3
        }

    except OCRError:
        raise

    except Exception as error:
        raise OCRError(
            "OCR processing failed. Check the image and Tesseract installation."
        ) from error
