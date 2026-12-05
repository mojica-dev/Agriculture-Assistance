from typing import Literal

from pydantic import BaseModel, Field


LivenessStatus = Literal[
    "not_assessed",
    "live",
    "spoof",
    "inconclusive"
]


class HealthResponse(BaseModel):
    status: str
    service: str
    version: str
    model: str


class FaceExtractionResponse(BaseModel):
    face_count: int = Field(ge=1, le=1)
    detection_score: float = Field(ge=0.0, le=1.0)
    embedding: list[float]
    model: str
    liveness_status: LivenessStatus = "not_assessed"
    liveness_assessed: bool = False


class FaceComparisonResponse(BaseModel):
    similarity: float = Field(ge=-1.0, le=1.0)
    similarity_threshold_passed: bool
    threshold: float = Field(ge=-1.0, le=1.0)
    model: str
    liveness_status: LivenessStatus = "not_assessed"
    liveness_assessed: bool = False
    identity_verified: bool = False


class ErrorResponse(BaseModel):
    detail: str