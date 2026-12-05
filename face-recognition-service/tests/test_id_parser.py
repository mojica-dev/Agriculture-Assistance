import unittest

from app.id_field_parser import parse_id_fields


class TestIDParser(unittest.TestCase):

    def test_extracts_labeled_fields(self):
        text = """
        FULL NAME: Juan Dela Cruz
        DATE OF BIRTH: 01/02/1990
        ADDRESS: 123 Main Street
        ID NO: 123456789
        DATE OF EXPIRY: 01/02/2030
        """

        result = parse_id_fields(text)

        self.assertEqual(
            result["fields"]["full_name"],
            "Juan Dela Cruz"
        )
        self.assertEqual(
            result["fields"]["birth_date"],
            "01/02/1990"
        )
        self.assertEqual(
            result["fields"]["address"],
            "123 Main Street"
        )
        self.assertEqual(
            result["fields"]["id_number"],
            "123456789"
        )
        self.assertEqual(
            result["fields"]["expiration_date"],
            "01/02/2030"
        )
        self.assertTrue(result["complete"])

    def test_detects_missing_required_fields(self):
        result = parse_id_fields("FULL NAME: Juan Dela Cruz")

        self.assertEqual(
            result["missing_fields"],
            ["birth_date", "address", "id_number"]
        )
        self.assertFalse(result["complete"])

    def test_does_not_guess_unlabeled_dates(self):
        result = parse_id_fields(
            "Juan Dela Cruz\n01/02/1990"
        )

        self.assertIsNone(result["fields"]["birth_date"])
        self.assertIn("01/02/1990", result["detected_dates"])

    def test_manual_review_is_always_required(self):
        result = parse_id_fields(
            "FULL NAME: Juan Dela Cruz"
        )

        self.assertTrue(result["requires_manual_review"])

    def test_extracts_philsys_number_for_national_id(self):
        text = """
        FULL NAME: Test Person
        DATE OF BIRTH: 01/02/1990
        ADDRESS: 123 Test Road
        1234-5678-9012
        """

        result = parse_id_fields(text, id_type="national_id")

        self.assertIsNotNone(result["fields"]["id_number"])

    def test_does_not_use_philsys_fallback_for_other_id_types(self):
        text = """
        FULL NAME: Test Person
        DATE OF BIRTH: 01/02/1990
        ADDRESS: 123 Test Road
        1234-5678-9012
        """

        result = parse_id_fields(text, id_type="passport")

        self.assertIsNone(result["fields"]["id_number"])


if __name__ == "__main__":
    unittest.main()