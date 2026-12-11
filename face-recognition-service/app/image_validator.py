import cv2
import numpy as np

from app.config import settings


class ImageValidationError(ValueError):
    """Raised when an uploaded image fails validation."""


def validate_image_bytes(
    image_bytes: bytes,
    content_type: str,
    check_blur: bool = True,
    minimum_dimension: int = 160,
    minimum_blur_score: float = 20.0,
    minimum_brightness: float = 40.0,
    maximum_brightness: float = 220.0
) -> np.ndarray:
    """
    Validate an uploaded image and return its decoded OpenCV image.

    Images are processed in memory and are never saved to disk.
    """

    if not image_bytes:
        raise ImageValidationError("The uploaded image is empty.")

    if len(image_bytes) > settings.max_image_size:
        raise ImageValidationError("The image exceeds the 5 MB size limit.")

    if content_type not in settings.allowed_image_types:
        raise ImageValidationError(
            "Unsupported image format. Please upload a JPEG or PNG image."
        )

    image_array = np.frombuffer(image_bytes, dtype=np.uint8)
    image = cv2.imdecode(image_array, cv2.IMREAD_COLOR)

    if image is None:
        raise ImageValidationError(
            "The uploaded file is not a valid or readable image."
        )

    height, width = image.shape[:2]

    if width < minimum_dimension or height < minimum_dimension:
        raise ImageValidationError(
            "The image resolution is too small. "
            f"Minimum dimensions are {minimum_dimension} x {minimum_dimension} pixels."
        )

    if width > 6000 or height > 6000 or width * height > 20_000_000:
        raise ImageValidationError(
            "The image dimensions are too large. Maximum allowed resolution is 20 megapixels."
        )

    grayscale = cv2.cvtColor(image, cv2.COLOR_BGR2GRAY)

    # Keep a minimum sharpness check without rejecting moderately soft captures.
    if check_blur:
        blur_score = cv2.Laplacian(
            grayscale,
            cv2.CV_64F
        ).var()

        print(f"Image validation: {width}x{height}, blur_score={blur_score:.2f}")

        if blur_score < minimum_blur_score:
            raise ImageValidationError(
                "The image appears too blurry. Please capture a clearer image."
            )

    # Check average image brightness.
    brightness = float(np.mean(grayscale))

    if brightness < minimum_brightness:
        raise ImageValidationError(
            "The image is too dark. Please capture it in better lighting."
        )

    if brightness > maximum_brightness:
        raise ImageValidationError(
            "The image is overexposed. Please reduce the lighting and try again."
        )

    return image
