<!-- Project Quick-View Detail Modal (Global Shared Component) -->
<div class="modal fade" id="projectDetailModal" tabindex="-1" aria-labelledby="projectDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content rounded-lg border-0 overflow-hidden shadow-lg">
            <div class="modal-body p-0">
                <div class="row g-0">
                    <!-- Modal Left: Project Image -->
                    <div class="col-lg-7 bg-dark d-flex align-items-center justify-content-center position-relative">
                        <img src="" id="modalProjectImage" class="img-fluid w-100 object-fit-cover max-height-600" alt="Project Visual Preview">
                        <div class="position-absolute top-0 start-0 m-3 d-lg-none">
                            <span class="badge bg-dark-glass text-white font-sans x-small" id="modalProjectNumberMobile">01</span>
                        </div>
                    </div>
                    <!-- Modal Right: Project Metadata -->
                    <div class="col-lg-5 p-4 p-md-5 d-flex flex-column justify-content-between bg-white position-relative">
                        <button type="button" class="btn-close position-absolute top-0 end-0 m-4" data-bs-dismiss="modal" aria-label="Close"></button>
                        
                        <div>
                            <span class="text-accent font-serif display-6 fw-bold d-block mb-1" id="modalProjectNumber">01</span>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-terracotta text-white font-sans" id="modalProjectCategory">Architecture</span>
                                <span class="badge bg-dark text-white font-sans" id="modalProjectProduct">Glass Monoliths</span>
                            </div>
                            
                            <h2 class="font-serif fw-bold h3 mb-2" id="modalProjectTitle">THE GLASS VILLA</h2>
                            
                            <p class="text-muted small mb-4 lh-base" id="modalProjectDesc">
                                &nbsp;
                            </p>

                            <!-- Specifications Table -->
                            <div class="border-top border-bottom border-subtle py-3 mb-4">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <span class="d-block text-muted x-small text-uppercase tracking-wider fw-bold">LOCATION</span>
                                        <span class="fw-semibold text-heading small" id="modalProjectLocation">Malibu, USA</span>
                                    </div>
                                    <div class="col-6">
                                        <span class="d-block text-muted x-small text-uppercase tracking-wider fw-bold">COMPLETION YEAR</span>
                                        <span class="fw-semibold text-heading small" id="modalProjectYear">2025</span>
                                    </div>
                                    <div class="col-6">
                                        <span class="d-block text-muted x-small text-uppercase tracking-wider fw-bold">SERVICE</span>
                                        <span class="fw-semibold text-heading small" id="modalProjectService">Residential Architecture</span>
                                    </div>
                                    <div class="col-6">
                                        <span class="d-block text-muted x-small text-uppercase tracking-wider fw-bold">TOTAL AREA</span>
                                        <span class="fw-semibold text-heading small" id="modalProjectArea">12,500 sq ft</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <a href="contact#contact-inquiry-form" class="btn-premium btn-accent w-100 text-center" data-bs-dismiss="modal">
                                INQUIRE SIMILAR PROJECT <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
