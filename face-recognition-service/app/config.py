
from functools import lru_cache
from pydantic import SecretStr
from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    model_config = SettingsConfigDict(
        env_file=".env",
        env_file_encoding="utf-8",
        extra="ignore"
    )

    app_name: str = "Farmer Face Recognition Service"
    app_version: str = "1.0.0"

    api_key: SecretStr

    model_name: str = "buffalo_l"
    execution_provider: str = "CPUExecutionProvider"

    detection_width: int = 640
    detection_height: int = 640
    minimum_detection_score: float = 0.60
    similarity_threshold: float = 0.50

    max_image_size: int = 5 * 1024 * 1024

    allowed_image_types: tuple[str, ...] = (
        "image/jpeg",
        "image/png"
    )


@lru_cache
def get_settings() -> Settings:
    return Settings()


settings = get_settings()
