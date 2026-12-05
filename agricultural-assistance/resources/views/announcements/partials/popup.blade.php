@if(isset($announcements) && $announcements->isNotEmpty())
    <div class="modal fade"
         id="announcementPopupModal"
         tabindex="-1"
         aria-labelledby="announcementPopupModalLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">

                <div class="modal-header text-white"
                     style="background-color: #245c36;">
                    <h5 class="modal-title fw-bold"
                        id="announcementPopupModalLabel">
                        <i class="bi bi-megaphone-fill me-2"></i>
                        Latest Announcements
                    </h5>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>

                <div class="modal-body p-4"
                     style="max-height: 70vh; overflow-y: auto;">

                    @foreach($announcements as $announcement)
                        <article class="announcement-popup-item {{ $loop->first ? '' : 'd-none' }}"
                                 data-announcement-id="{{ $announcement->id }}">

                            <h5 class="fw-bold mb-2">
                                {{ $announcement->title }}
                            </h5>

                            <small class="text-muted d-block mb-3">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ $announcement->published_at->format('F d, Y h:i A') }}
                            </small>

                            @if($announcement->image_path)
                                <div class="text-center mb-3">
                                    <img src="{{ asset('storage/' . $announcement->image_path) }}"
                                         alt="{{ $announcement->title }}"
                                         class="img-fluid rounded"
                                         style="max-height: 300px; object-fit: contain;">
                                </div>
                            @endif

                            <div style="white-space: pre-line;">
                                {{ $announcement->content }}
                            </div>
                        </article>
                    @endforeach

                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button"
                            class="btn btn-outline-success"
                            id="announcementPrevious">
                        <i class="bi bi-chevron-left me-1"></i>Previous
                    </button>

                    <button type="button"
                            class="btn btn-success"
                            data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="button"
                            class="btn btn-outline-success"
                            id="announcementNext">
                        Next<i class="bi bi-chevron-right ms-1"></i>
                    </button>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalElement = document.getElementById('announcementPopupModal');

                if (!modalElement || typeof bootstrap === 'undefined') {
                    return;
                }

                const announcementItems = modalElement.querySelectorAll(
                    '.announcement-popup-item'
                );

                announcementItems.forEach(function (item) {
                    item.classList.add('d-none');
                });

                if (announcementItems.length === 0) {
                    modalElement.remove();
                    return;
                }

                let currentIndex = 0;
                const visibleItems = Array.from(announcementItems);
                const previousButton = modalElement.querySelector('#announcementPrevious');
                const nextButton = modalElement.querySelector('#announcementNext');

                const showAnnouncement = function (index) {
                    visibleItems.forEach(function (item, itemIndex) {
                        item.classList.toggle('d-none', itemIndex !== index);
                    });

                    if (previousButton) {
                        previousButton.disabled = index === 0;
                    }

                    if (nextButton) {
                        nextButton.disabled = index === visibleItems.length - 1;
                    }
                };

                if (previousButton) {
                    previousButton.addEventListener('click', function () {
                        if (currentIndex > 0) {
                            currentIndex -= 1;
                            showAnnouncement(currentIndex);
                        }
                    });
                }

                if (nextButton) {
                    nextButton.addEventListener('click', function () {
                        if (currentIndex < visibleItems.length - 1) {
                            currentIndex += 1;
                            showAnnouncement(currentIndex);
                        }
                    });
                }

                showAnnouncement(currentIndex);

                const announcementModal = new bootstrap.Modal(modalElement);
                announcementModal.show();
            });
        </script>
    @endpush
@endif
