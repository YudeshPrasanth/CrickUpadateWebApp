<link href="<?= base_url('assets/css/match.css') ?>" rel="stylesheet" />


<section class="hero-section live-match-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="common-text-heading w-100 text-center mb-4">
                <h2 class="underline-heading position-relative d-inline-block pb-2">Posted Tournaments</h2>
                <h4 class="section-subtitle-mainplayer text-muted mt-3">
                    Stay Tuned for Live Coverage: Real-Time Scores, Expert Insights, and Instant Highlights
                </h4>
            </div>
            <div class="row mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="image-container-tournment">
                        <img src="./assets/image/tourment.webp" alt="tournament" class="tournment-img-tournment" />
                        <div class="image-overlay-tournment">
                            <div class="action-buttons-tournment">
                                <button class="action-btn-tournment" onclick="shareImage('./assets/image/tourment.webp')">
                                    <i class="fas fa-share-alt"></i>
                                </button>
                                <button class="action-btn-tournment" data-bs-toggle="modal" data-bs-target="#imageModal-tournment"
                                    onclick="showFullImage('./assets/image/tourment.webp')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="image-container-tournment">
                        <img src="./assets/image/tournment01.jpg" alt="tournament" class="tournment-img-tournment" />
                        <div class="image-overlay-tournment">
                            <div class="action-buttons-tournment">
                                <button class="action-btn-tournment" onclick="shareImage('./assets/image/tournment01.jpg')">
                                    <i class="fas fa-share-alt"></i>
                                </button>
                                <button class="action-btn-tournment" data-bs-toggle="modal" data-bs-target="#imageModal-tournment"
                                    onclick="showFullImage('./assets/image/tournment01.jpg')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="image-container-tournment">
                        <img src="./assets/image/tournment03.webp" alt="tournament" class="tournment-img-tournment" />
                        <div class="image-overlay-tournment">
                            <div class="action-buttons-tournment">
                                <button class="action-btn-tournment" onclick="shareImage('./assets/image/tournment03.webp')">
                                    <i class="fas fa-share-alt"></i>
                                </button>
                                <button class="action-btn-tournment" data-bs-toggle="modal" data-bs-target="#imageModal-tournment"
                                    onclick="showFullImage('./assets/image/tournment03.webp')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="image-container-tournment">
                        <img src="./assets/image/tournment02.jpg" alt="tournament" class="tournment-img-tournment" />
                        <div class="image-overlay-tournment">
                            <div class="action-buttons-tournment">
                                <button class="action-btn-tournment" onclick="shareImage('./assets/image/tournment02.jpg')">
                                    <i class="fas fa-share-alt"></i>
                                </button>
                                <button class="action-btn-tournment" data-bs-toggle="modal" data-bs-target="#imageModal-tournment"
                                    onclick="showFullImage('./assets/image/tournment02.jpg')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Image Modal -->
<div class="modal fade" id="imageModal-tournment" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="fullSizeImage-tournment" src="" alt="Full size tournament image" class="modal-image-tournment">
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/landing.js') ?>"></script>