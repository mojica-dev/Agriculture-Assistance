from dataclasses import dataclass
from typing import Literal


LivenessStatus = Literal["not_assessed", "live", "spoof", "inconclusive"]


@dataclass
class LivenessResult:
    status: LivenessStatus
    assessed: bool
    message: str


def assess_liveness() -> LivenessResult:
    """
    Placeholder for a future presentation-attack detection model.

    No liveness decision is made until a dedicated anti-spoofing
    model has been integrated and validated.
    """

    return LivenessResult(
        status="not_assessed",
        assessed=False,
        message=(
            "Liveness detection is not yet implemented. "
            "Face matching alone does not establish that a person is live."
        )
    )
