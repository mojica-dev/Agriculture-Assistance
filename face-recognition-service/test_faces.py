
from insightface.app import FaceAnalysis
import cv2
import numpy as np
from pathlib import Path

# Project paths
BASE_DIR = Path(__file__).resolve().parent
SAMPLES_DIR = BASE_DIR / "samples"

ID_IMAGE = SAMPLES_DIR / "id_portrait.jpg"
SELFIE_IMAGE = SAMPLES_DIR / "registration_selfie.jpg"

# Initialize InsightFace
app = FaceAnalysis(
    name="buffalo_l",
    providers=["CPUExecutionProvider"]
)

app.prepare(ctx_id=-1, det_size=(640, 640))


def analyze_image(image_path, label):
    print(f"\nAnalyzing: {label}")

    if not image_path.exists():
        print("ERROR: Image file not found.")
        return None

    image = cv2.imread(str(image_path))

    if image is None:
        print("ERROR: Could not read image.")
        return None

    faces = app.get(image)

    print(f"Detected faces: {len(faces)}")

    if len(faces) == 0:
        print("No face detected.")
        return None

    # Select the largest detected face
    face = max(
        faces,
        key=lambda f: (
            f.bbox[2] - f.bbox[0]
        ) * (
            f.bbox[3] - f.bbox[1]
        )
    )

    embedding = face.normed_embedding

    print("Face detected successfully.")
    print(f"Embedding dimensions: {embedding.shape[0]}")
    print(f"Detection confidence: {face.det_score:.4f}")

    return embedding


# Analyze both images
id_embedding = analyze_image(ID_IMAGE, "ID Portrait")
selfie_embedding = analyze_image(
    SELFIE_IMAGE,
    "Registration Selfie"
)

# Preliminary similarity comparison
if id_embedding is not None and selfie_embedding is not None:
    similarity = float(
        np.dot(id_embedding, selfie_embedding)
    )

    print("\n--- PRELIMINARY COMPARISON ---")
    print(f"Cosine similarity: {similarity:.4f}")
    print("This score is experimental, not an identity verdict.")
else:
    print("\nComparison skipped because one or both faces were not detected.")
