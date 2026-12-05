import numpy as np
from insightface.app import FaceAnalysis

from app.config import settings


class FaceProcessingError(ValueError):
    """Raised when face detection or processing fails."""


class FaceEngine:
    def __init__(self):
        self.model = FaceAnalysis(
            name=settings.model_name,
            providers=[settings.execution_provider]
        )

        self.model.prepare(
            ctx_id=-1,
            det_size=(
                settings.detection_width,
                settings.detection_height
            )
        )

    def extract_embedding(self, image: np.ndarray) -> dict:
        """
        Detect exactly one face and extract its normalized embedding.
        """

        faces = self.model.get(image)

        if len(faces) == 0:
            raise FaceProcessingError("No face was detected in the image.")

        if len(faces) > 1:
            raise FaceProcessingError(
                "Multiple faces detected. Please submit an image containing only one face."
            )

        face = faces[0]

        embedding = np.asarray(
            face.normed_embedding,
            dtype=np.float32
        )

        if embedding.shape != (512,):
            raise FaceProcessingError(
                "The face model returned an invalid embedding."
            )

        return {
            "embedding": embedding,
            "detection_score": float(face.det_score),
            "face_count": len(faces)
        }

    @staticmethod
    def compare_embeddings(
        first_embedding: np.ndarray,
        second_embedding: np.ndarray
    ) -> float:
        """
        Calculate cosine similarity between two normalized embeddings.

        The returned value is a similarity score, not a probability
        or proof of identity.
        """

        first = np.asarray(first_embedding, dtype=np.float32)
        second = np.asarray(second_embedding, dtype=np.float32)

        if first.shape != (512,) or second.shape != (512,):
            raise FaceProcessingError(
                "Both embeddings must contain exactly 512 values."
            )

        if not np.all(np.isfinite(first)) or not np.all(np.isfinite(second)):
            raise FaceProcessingError(
                "Embedding contains invalid numerical values."
            )

        first_norm = np.linalg.norm(first)
        second_norm = np.linalg.norm(second)

        if first_norm == 0 or second_norm == 0:
            raise FaceProcessingError(
                "Cannot compare an empty face embedding."
            )

        similarity = float(
            np.dot(first, second) / (first_norm * second_norm)
        )

        return float(np.clip(similarity, -1.0, 1.0))


face_engine = FaceEngine()
