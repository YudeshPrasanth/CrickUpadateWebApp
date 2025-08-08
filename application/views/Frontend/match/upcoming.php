      <link href="<?= base_url('assets/css/match.css') ?>" rel="stylesheet" />


      <section class="hero-section live-match-section py-5">
          <div class="container">
              <div class="row justify-content-center">
                  <!-- Section Heading -->
                  <div class="common-text-heading w-100 text-center mb-4">
                      <h2 class="underline-heading position-relative d-inline-block pb-2">Upcoming Match</h2>
                      <h4 class="section-subtitle-mainplayer text-muted mt-3">
                          Match Broadcast: Real-Time Updates and Expert Analysis
                      </h4>
                  </div>




                  <div class="col-lg-6 col-md-10 col-sm-12 mb-4">
                      <div class="card match-card p-4 shadow-lg border-0" id="upcomingMatchCard">
                          <div class="row">
                              <div class="col-md-12">
                                  <div class="d-flex justify-content-between align-items-center mb-3">
                                      <div class="team-info d-flex align-items-center">
                                          <img src="https://flagsapi.com/IN/flat/48.png" alt="India" class="team-flag me-2" width="32">
                                          <div class="team-name text-primary text-team" id="team1">India</div>
                                      </div>
                                      <div class="vs-text fw-bold text-muted">vs</div>
                                      <div class="team-info d-flex align-items-center">
                                          <img src="https://flagsapi.com/AU/flat/48.png" alt="Australia" class="team-flag me-2" width="32">
                                          <div class="team-name text-danger text-team" id="team2">Australia</div>
                                      </div>
                                  </div>

                                  <div class="match-details mt-3">
                                      <small class="text-muted d-block mb-1">
                                          <i class="fas fa-calendar-alt me-2"></i>Aug 12, 2025 • 2:00 PM IST
                                      </small>
                                      <small class="text-muted d-block">
                                          <i class="fas fa-map-marker-alt me-2"></i>Narendra Modi Stadium, Ahmedabad
                                      </small>
                                  </div>

                                  <!-- Countdown Placeholder -->
                                  <div class="countdown-timer text-center text-success  my-3">
                                      Countdown: <span id="matchCountdown">06 Days 14 Hrs 25 Min</span>
                                  </div>

                                  <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-3">
                                      <div class="status scheduled-match text-black " id="status">Match Scheduled</div>
                                      <div class="weather-info">
                                          <i class="fas fa-cloud-sun me-1"></i>
                                          <span>32°C • Sunny</span>
                                      </div>
                                  </div>
                              </div>

                              <div class="col-md-12 d-flex align-items-center justify-content-center mt-4">
                                  <div class="text-center">
                                      <button class="btn btn-outline-primary view-more-btn" id="viewMoreBtn" data-bs-toggle="modal" data-bs-target="#matchDetailsModal">
                                          <i class="fas fa-calendar-day me-2"></i> Match Details
                                      </button>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>


                  <div class="col-lg-6 col-md-10 col-sm-12 mb-4">
                      <div class="card match-card p-4 shadow-lg border-0" id="upcomingMatchCard">
                          <div class="row">
                              <div class="col-md-12">
                                  <div class="d-flex justify-content-between align-items-center mb-3">
                                      <div class="team-info d-flex align-items-center">
                                          <img src="https://flagsapi.com/IN/flat/48.png" alt="India" class="team-flag me-2" width="32">
                                          <div class="team-name text-primary text-team" id="team1">India</div>
                                      </div>
                                      <div class="vs-text fw-bold text-muted">vs</div>
                                      <div class="team-info d-flex align-items-center">
                                          <img src="https://flagsapi.com/AU/flat/48.png" alt="Australia" class="team-flag me-2" width="32">
                                          <div class="team-name text-danger text-team" id="team2">Australia</div>
                                      </div>
                                  </div>

                                  <div class="match-details mt-3">
                                      <small class="text-muted d-block mb-1">
                                          <i class="fas fa-calendar-alt me-2"></i>Aug 12, 2025 • 2:00 PM IST
                                      </small>
                                      <small class="text-muted d-block">
                                          <i class="fas fa-map-marker-alt me-2"></i>Narendra Modi Stadium, Ahmedabad
                                      </small>
                                  </div>

                                  <!-- Countdown Placeholder -->
                                  <div class="countdown-timer text-center text-success my-3">
                                      Countdown: <span id="matchCountdown">06 Days 14 Hrs 25 Min</span>
                                  </div>

                                  <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-3">
                                      <div class="status scheduled-match text-black " id="status">Match Scheduled</div>
                                      <div class="weather-info">
                                          <i class="fas fa-cloud-sun me-1"></i>
                                          <span>32°C • Sunny</span>
                                      </div>
                                  </div>
                              </div>

                              <div class="col-md-12 d-flex align-items-center justify-content-center mt-4">
                                  <div class="text-center">
                                      <button class="btn btn-outline-primary view-more-btn" id="viewMoreBtn" data-bs-toggle="modal" data-bs-target="#matchDetailsModal">
                                          <i class="fas fa-calendar-day me-2"></i> Match Details
                                      </button>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>


                  <!-- Match Details Modal -->
                  <div class="modal fade" id="matchDetailsModal" tabindex="-1" aria-labelledby="matchDetailsModalLabel" aria-hidden="true">
                      <div class="modal-dialog modal-lg modal-dialog-centered">
                          <div class="modal-content">
                              <div class="modal-header bg-primary text-white">
                                  <h5 class="modal-title" id="matchDetailsModalLabel">Match Details</h5>
                                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                  <div class="row">
                                      <div class="col-md-6">
                                          <div class="team-details p-3 mb-4 bg-light rounded">
                                              <h5 class="text-center mb-3 model-text-common">Teams</h5>
                                              <div class="d-flex justify-content-between align-items-center">
                                                  <div class="text-center">
                                                      <img src="https://flagsapi.com/IN/flat/64.png" alt="India" class="img-fluid mb-2" width="60">
                                                      <h6>India</h6>
                                                      <small class="text-muted">Rank: #1</small>
                                                  </div>
                                                  <div class="vs-text-lg fw-bold mx-4">VS</div>
                                                  <div class="text-center">
                                                      <img src="https://flagsapi.com/AU/flat/64.png" alt="Australia" class="img-fluid mb-2" width="60">
                                                      <h6>Australia</h6>
                                                      <small class="text-muted">Rank: #3</small>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>

                                      <div class="col-md-6">
                                          <div class="weather-forecast p-3 mb-4 bg-light rounded">
                                              <h5 class="mb-3 text-center model-text-common">Weather Forecast</h5>
                                              <div class="d-flex align-items-center mb-3">
                                                  <i class="fas fa-cloud-sun fs-1 me-3 text-warning"></i>
                                                  <div>
                                                      <h6 class="mb-4">Sunny</h6>
                                                      <small class="text-muted">32°C • Humidity 45%</small>
                                                  </div>
                                              </div>
                                              <div class="progress mb-2" style="height: 8px;">
                                                  <div class="progress-bar bg-warning" role="progressbar" style="width: 10%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                              </div>
                                              <small class="text-muted">10% chance of rain</small>
                                          </div>
                                      </div>
                                      <div class="row">
                                          <div class="col-md-2"></div>
                                          <div class="col-md-8 justify-content-center">
                                              <!-- Match Info -->
                                              <div class="upcoming-match-info mb-4  justify-content-center">
                                                  <h5 class="mb-3 fw-bold text-center model-text-common">Match Information</h5>
                                                  <div class="table-responsive">
                                                      <table class="table table-bordered align-middle">
                                                          <tbody>
                                                              <tr class="bg-light">
                                                                  <th scope="row" class="w-25"><i class="fas fa-calendar-alt me-2 text-primary"></i>Date</th>
                                                                  <td>Aug 12, 2025</td>
                                                              </tr>
                                                              <tr>
                                                                  <th scope="row"><i class="fas fa-clock me-2 text-primary"></i>Time</th>
                                                                  <td>2:00 PM IST</td>
                                                              </tr>
                                                              <tr class="bg-light">
                                                                  <th scope="row"><i class="fas fa-map-marker-alt me-2 text-primary"></i>Venue</th>
                                                                  <td>Narendra Modi Stadium, Ahmedabad</td>
                                                              </tr>
                                                              <tr>
                                                                  <th scope="row"><i class="fas fa-trophy me-2 text-primary"></i>Series</th>
                                                                  <td>Border-Gavaskar Trophy</td>
                                                              </tr>
                                                              <tr class="bg-light">
                                                                  <th scope="row"><i class="fas fa-tshirt me-2 text-primary"></i>Format</th>
                                                                  <td>Test Match (Day 1 of 5)</td>
                                                              </tr>
                                                          </tbody>
                                                      </table>
                                                  </div>
                                              </div>
                                          </div>
                                          <div class="col-md-2"></div>

                                      </div>

                                  </div>
                              </div>
                              <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                  <button type="button" class="btn btn-primary">
                                      <i class="fas fa-bell me-2"></i> Set Reminder
                                  </button>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </section>




      <script src="<?= base_url('assets/js/landing.js') ?>"></script>