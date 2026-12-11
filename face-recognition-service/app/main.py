import secrets

from fastapi import FastAPI, File, Form, Header, HTTPException, UploadFile

from app.config import settings
from app.face_engine import FaceProcessingError, face_engine
from app.image_validator import ImageValidationError, validate_image_bytes
from app.schemas import (
    HealthResponse,
    FaceExtractionResponse,
    FaceComparisonResponse,
)
from app.ocr_engine import OCRError, extract_text
from app.id_field_parser import parse_id_fields

app = FastAPI(
    title=settings.app_name,
    version=settings.app_version,
    description="Academic prototype face-recognition API."
)


def verify_api_key(api_key: str | None):
    expected_key = settings.api_key.get_secret_value()

    if not api_key or not secrets.compare_digest(api_key, expected_key):
        raise HTTPException(
            status_code=401,
            detail="Invalid or missing API key."
        )


async def read_and_validate_image(
    file: UploadFile,
    check_blur: bool = True,
    minimum_dimension: int = 160,
    minimum_blur_score: float = 20.0,
    minimum_brightness: float = 40.0,
    maximum_brightness: float = 220.0
):
    image_bytes = await file.read(settings.max_image_size + 1)

    try:
        return validate_image_bytes(
            image_bytes,
            file.content_type or "",
            check_blur=check_blur,
            minimum_dimension=minimum_dimension,
            minimum_blur_score=minimum_blur_score,
            minimum_brightness=minimum_brightness,
            maximum_brightness=maximum_brightness
        )
    except ImageValidationError as error:
        raise HTTPException(
            status_code=400,
            detail=str(error)
        )


@app.get("/health", response_model=HealthResponse)
def health_check():
    return HealthResponse(
        status="ok",
        service=settings.app_name,
        version=settings.app_version,
        model=settings.model_name
    )

@app.post("/api/v1/ids/ocr")
async def scan_id(
    file: UploadFile = File(...),
    id_type: str = Form(...),
    x_api_key: str | None = Header(default=None)
):
    verify_api_key(x_api_key)

    image = await read_and_validate_image(
        file,
        minimum_blur_score=10.0,
        minimum_brightness=30.0,
        maximum_brightness=250.0
    )

    try:
        result = extract_text(image)
        parsed = parse_id_fields(
            result["text"],
            id_type=id_type
        )

        return {
            "ocr_status": "completed" if result["readable"] else "failed",
            "extracted_text": result["text"],
            "word_count": result["word_count"],
            "readability_score": result["readability_score"],
            "readable": result["readable"],
            "extracted_fields": parsed["fields"],
            "detected_dates": parsed["detected_dates"],
            "missing_fields": parsed["missing_fields"],
            "fields_complete": parsed["complete"],
            "requires_manual_review": parsed["requires_manual_review"],
            "authenticity_verified": False
        }

    except OCRError as error:
        raise HTTPException(
            status_code=400,
            detail=str(error)
        )

@app.post(
    "/api/v1/faces/extract",
    response_model=FaceExtractionResponse
)
async def extract_face(
    file: UploadFile = File(...),
    x_api_key: str | None = Header(default=None)
):
    verify_api_key(x_api_key)

    image = await read_and_validate_image(file)

    try:
        result = face_engine.extract_embedding(image)

        if result["detection_score"] < settings.minimum_detection_score:
            raise HTTPException(
                status_code=400,
                detail="Face detection confidence is too low."
            )

        return FaceExtractionResponse(
            face_count=result["face_count"],
            detection_score=result["detection_score"],
            embedding=result["embedding"].tolist(),
            model=settings.model_name,
            liveness_status="not_assessed",
            liveness_assessed=False
        )

    except FaceProcessingError as error:
        raise HTTPException(
            status_code=400,
            detail=str(error)
        )


@app.post(
    "/api/v1/faces/compare",
    response_model=FaceComparisonResponse
)
async def compare_faces(
    first_image: UploadFile = File(...),
    second_image: UploadFile = File(...),
    x_api_key: str | None = Header(default=None)
):
    verify_api_key(x_api_key)

    try:
        first = await read_and_validate_image(
            first_image,
            minimum_dimension=80,
            minimum_blur_score=10.0
        )
    except HTTPException as error:
        raise HTTPException(
            status_code=error.status_code,
            detail=f"ID portrait: {error.detail}"
        ) from error

    try:
        second = await read_and_validate_image(second_image)
    except HTTPException as error:
        raise HTTPException(
            status_code=error.status_code,
            detail=f"Final selfie: {error.detail}"
        ) from error

    try:
        try:
            first_result = face_engine.extract_embedding(first)
        except FaceProcessingError as error:
            raise HTTPException(
                status_code=400,
                detail=f"ID portrait: {error}"
            ) from error

        try:
            second_result = face_engine.extract_embedding(second)
        except FaceProcessingError as error:
            raise HTTPException(
                status_code=400,
                detail=f"Final selfie: {error}"
            ) from error

        if (
            first_result["detection_score"] < settings.minimum_detection_score
            or second_result["detection_score"] < settings.minimum_detection_score
        ):
            raise HTTPException(
                status_code=400,
                detail="Face detection confidence is too low in one or both images."
            )

        similarity = face_engine.compare_embeddings(
            first_result["embedding"],
            second_result["embedding"]
        )
        threshold = settings.similarity_threshold

        return FaceComparisonResponse(
            similarity=similarity,
            similarity_threshold_passed=similarity >= threshold,
            threshold=threshold,
            model=settings.model_name,
            liveness_status="not_assessed",
            liveness_assessed=False,
            identity_verified=False
        )

    except FaceProcessingError as error:
        raise HTTPException(
            status_code=400,
            detail=str(error)
        )
