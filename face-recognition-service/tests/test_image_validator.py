import unittest
from unittest.mock import patch

import cv2
import numpy as np

from app.image_validator import ImageValidationError, validate_image_bytes


class TestImageValidator(unittest.TestCase):

    def test_accepts_image_with_blur_score_of_22_72(self):
        image = np.full((160, 160, 3), 128, dtype=np.uint8)
        encoded, image_bytes = cv2.imencode(".png", image)

        self.assertTrue(encoded)

        laplacian = np.array(
            [-np.sqrt(22.72), np.sqrt(22.72)],
            dtype=np.float64
        )

        with patch(
            "app.image_validator.cv2.Laplacian",
            return_value=laplacian
        ):
            validated_image = validate_image_bytes(
                image_bytes.tobytes(),
                "image/png"
            )

        self.assertEqual(validated_image.shape, image.shape)

    def test_accepts_small_id_portrait_crop_with_configured_minimum(self):
        image = np.full((100, 120, 3), 128, dtype=np.uint8)
        encoded, image_bytes = cv2.imencode(".png", image)

        self.assertTrue(encoded)

        laplacian = np.array(
            [-np.sqrt(22.72), np.sqrt(22.72)],
            dtype=np.float64
        )

        with patch(
            "app.image_validator.cv2.Laplacian",
            return_value=laplacian
        ):
            validated_image = validate_image_bytes(
                image_bytes.tobytes(),
                "image/png",
                minimum_dimension=80
            )

        self.assertEqual(validated_image.shape, image.shape)

    def test_keeps_default_minimum_for_non_crop_images(self):
        image = np.full((100, 120, 3), 128, dtype=np.uint8)
        encoded, image_bytes = cv2.imencode(".png", image)

        self.assertTrue(encoded)

        with self.assertRaisesRegex(
            ImageValidationError,
            "Minimum dimensions are 160 x 160 pixels"
        ):
            validate_image_bytes(
                image_bytes.tobytes(),
                "image/png"
            )

    def test_uses_lower_blur_threshold_when_validating_id_portrait_crop(self):
        image = np.full((100, 120, 3), 128, dtype=np.uint8)
        encoded, image_bytes = cv2.imencode(".png", image)

        self.assertTrue(encoded)

        laplacian = np.array(
            [-np.sqrt(12.5), np.sqrt(12.5)],
            dtype=np.float64
        )

        with patch(
            "app.image_validator.cv2.Laplacian",
            return_value=laplacian
        ):
            validated_image = validate_image_bytes(
                image_bytes.tobytes(),
                "image/png",
                minimum_dimension=80,
                minimum_blur_score=10.0
            )

        self.assertEqual(validated_image.shape, image.shape)

    def test_accepts_id_image_with_blur_score_between_10_and_20(self):
        image = np.full((160, 160, 3), 128, dtype=np.uint8)
        encoded, image_bytes = cv2.imencode(".png", image)

        self.assertTrue(encoded)

        laplacian = np.array(
            [-np.sqrt(12.5), np.sqrt(12.5)],
            dtype=np.float64
        )

        with patch(
            "app.image_validator.cv2.Laplacian",
            return_value=laplacian
        ):
            with self.assertRaisesRegex(
                ImageValidationError,
                "too blurry"
            ):
                validate_image_bytes(
                    image_bytes.tobytes(),
                    "image/png"
                )

            validated_image = validate_image_bytes(
                image_bytes.tobytes(),
                "image/png",
                minimum_blur_score=10.0
            )

        self.assertEqual(validated_image.shape, image.shape)

    def test_accepts_id_image_with_brightness_245_under_250_limit(self):
        image = np.full((160, 160, 3), 245, dtype=np.uint8)
        encoded, image_bytes = cv2.imencode(".png", image)

        self.assertTrue(encoded)

        with self.assertRaisesRegex(
            ImageValidationError,
            "overexposed"
        ):
            validate_image_bytes(
                image_bytes.tobytes(),
                "image/png",
                check_blur=False,
                maximum_brightness=240.0
            )

        validated_image = validate_image_bytes(
            image_bytes.tobytes(),
            "image/png",
            check_blur=False,
            maximum_brightness=250.0
        )

        self.assertEqual(validated_image.shape, image.shape)

    def test_accepts_id_image_with_brightness_35_above_30_minimum(self):
        image = np.full((160, 160, 3), 35, dtype=np.uint8)
        encoded, image_bytes = cv2.imencode(".png", image)

        self.assertTrue(encoded)

        with self.assertRaisesRegex(
            ImageValidationError,
            "too dark"
        ):
            validate_image_bytes(
                image_bytes.tobytes(),
                "image/png",
                check_blur=False
            )

        validated_image = validate_image_bytes(
            image_bytes.tobytes(),
            "image/png",
            check_blur=False,
            minimum_brightness=30.0
        )

        self.assertEqual(validated_image.shape, image.shape)


if __name__ == "__main__":
    unittest.main()
