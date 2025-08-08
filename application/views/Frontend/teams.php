      <link href="<?= base_url('assets/css/match.css') ?>" rel="stylesheet" />


      <section class="hero-section live-match-section py-5">
          <div class="container">
              <div class="row justify-content-center">
                  <div class="common-text-heading w-100 text-center mb-4">
                      <h2 class="underline-heading position-relative d-inline-block pb-2">Registered Teams</h2>
                      <h4 class="section-subtitle-mainplayer text-muted mt-3">
                          "Meet the registered teams — full squads, key stats, and upcoming fixtures at your fingertips."

                      </h4>
                  </div>

                  <div class="container">
                      <div class="row">
                          <div class="col-lg-4 mb-4">
                              <div class="squad-card">
                                  <div class="squad-header">
                                      <img src="./assets/image/logo.png" class="squad-logo" />
                                      <h2 class="squad-name">Vgp Riders</h2>
                                      <div class="squad-meta">Gobi • Founded 2008</div>
                                      <div class="squad-meta-caption mt-2">Caption <i class="fa-solid fa-angles-right"></i> <span style="text-decoration: underline;">Yudesh</span></div>

                                  </div>

                                  <div class="squad-content">
                                      <div class="squad-section-title">Team Squad</div>

                                      <div class="row g-3">
                                          <!-- First 4 players (always visible) -->
                                          <div class="col-6 col-sm-4 col-md-4">
                                              <div class="squad-player" data-player='{"name":"Virat Kohli","role":"Batsman","matches":220,"runs":7263,"avg":37.3,"sr":130,"photo":"https://randomuser.me/api/portraits/men/22.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/22.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Virat Kohli</div>
                                                  <div class="squad-player-role">Batsman</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4">
                                              <div class="squad-player" data-player='{"name":"Glenn Maxwell","role":"All-rounder","matches":110,"runs":2300,"wickets":45,"photo":"https://randomuser.me/api/portraits/men/33.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/33.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Glenn Maxwell</div>
                                                  <div class="squad-player-role">All-rounder</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4">
                                              <div class="squad-player" data-player='{"name":"Mohammed Siraj","role":"Bowler","matches":75,"wickets":95,"eco":8.2,"photo":"https://randomuser.me/api/portraits/men/44.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/44.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">M. Siraj</div>
                                                  <div class="squad-player-role">Bowler</div>
                                              </div>
                                          </div>


                                          <!-- Additional players (hidden by default) -->

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Faf du Plessis","role":"Batsman","matches":180,"runs":5600,"avg":35,"sr":132,"photo":"https://randomuser.me/api/portraits/men/55.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/55.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Faf du Plessis</div>
                                                  <div class="squad-player-role">Batsman</div>
                                              </div>
                                          </div>


                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Dinesh Karthik","role":"Wicketkeeper","matches":150,"runs":3500,"sr":135,"photo":"https://randomuser.me/api/portraits/men/66.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/66.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Dinesh Karthik</div>
                                                  <div class="squad-player-role">Wicketkeeper</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Wanindu Hasaranga","role":"Bowler","matches":50,"wickets":70,"eco":7.5,"photo":"https://randomuser.me/api/portraits/men/77.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/77.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">W. Hasaranga</div>
                                                  <div class="squad-player-role">Bowler</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Josh Hazlewood","role":"Bowler","matches":80,"wickets":110,"eco":7.8,"photo":"https://randomuser.me/api/portraits/men/88.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/88.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">J. Hazlewood</div>
                                                  <div class="squad-player-role">Bowler</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Shahbaz Ahmed","role":"All-rounder","matches":40,"runs":800,"wickets":25,"photo":"https://randomuser.me/api/portraits/men/99.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/99.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Shahbaz Ahmed</div>
                                                  <div class="squad-player-role">All-rounder</div>
                                              </div>
                                          </div>
                                      </div>

                                      <div class="text-end mt-3">
                                          <button class="btn btn-sm btn-primary view-squad-btn">
                                              <i class="fa-solid fa-chevron-down"></i> View Full Squad
                                          </button>
                                      </div>
                                  </div>
                              </div>
                          </div>

                          <div class="col-lg-4 mb-4">
                              <div class="squad-card">
                                  <div class="squad-header">
                                      <img src="./assets/image/logo1.png" class="squad-logo" />
                                      <h2 class="squad-name">Dkg main</h2>
                                      <div class="squad-meta">Erode • Founded 2011</div>
                                      <div class="squad-meta-caption mt-2">Caption <i class="fa-solid fa-angles-right"></i> <span style="text-decoration: underline;">Aj bhuvi</span></div>

                                  </div>

                                  <div class="squad-content">
                                      <div class="squad-section-title">Team Squad</div>

                                      <div class="row g-3">
                                          <!-- First 4 players (always visible) -->
                                          <div class="col-6 col-sm-4 col-md-4">
                                              <div class="squad-player" data-player='{"name":"Virat Kohli","role":"Batsman","matches":220,"runs":7263,"avg":37.3,"sr":130,"photo":"https://randomuser.me/api/portraits/men/22.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/22.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Virat Kohli</div>
                                                  <div class="squad-player-role">Batsman</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4">
                                              <div class="squad-player" data-player='{"name":"Glenn Maxwell","role":"All-rounder","matches":110,"runs":2300,"wickets":45,"photo":"https://randomuser.me/api/portraits/men/33.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/33.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Glenn Maxwell</div>
                                                  <div class="squad-player-role">All-rounder</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4">
                                              <div class="squad-player" data-player='{"name":"Mohammed Siraj","role":"Bowler","matches":75,"wickets":95,"eco":8.2,"photo":"https://randomuser.me/api/portraits/men/44.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/44.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">M. Siraj</div>
                                                  <div class="squad-player-role">Bowler</div>
                                              </div>
                                          </div>


                                          <!-- Additional players (hidden by default) -->

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Faf du Plessis","role":"Batsman","matches":180,"runs":5600,"avg":35,"sr":132,"photo":"https://randomuser.me/api/portraits/men/55.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/55.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Faf du Plessis</div>
                                                  <div class="squad-player-role">Batsman</div>
                                              </div>
                                          </div>


                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Dinesh Karthik","role":"Wicketkeeper","matches":150,"runs":3500,"sr":135,"photo":"https://randomuser.me/api/portraits/men/66.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/66.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Dinesh Karthik</div>
                                                  <div class="squad-player-role">Wicketkeeper</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Wanindu Hasaranga","role":"Bowler","matches":50,"wickets":70,"eco":7.5,"photo":"https://randomuser.me/api/portraits/men/77.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/77.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">W. Hasaranga</div>
                                                  <div class="squad-player-role">Bowler</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Josh Hazlewood","role":"Bowler","matches":80,"wickets":110,"eco":7.8,"photo":"https://randomuser.me/api/portraits/men/88.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/88.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">J. Hazlewood</div>
                                                  <div class="squad-player-role">Bowler</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Shahbaz Ahmed","role":"All-rounder","matches":40,"runs":800,"wickets":25,"photo":"https://randomuser.me/api/portraits/men/99.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/99.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Shahbaz Ahmed</div>
                                                  <div class="squad-player-role">All-rounder</div>
                                              </div>
                                          </div>
                                      </div>

                                      <div class="text-end mt-3">
                                          <button class="btn btn-sm btn-primary view-squad-btn">
                                              <i class="fa-solid fa-chevron-down"></i> View Full Squad
                                          </button>
                                      </div>
                                  </div>
                              </div>
                          </div>

                          <div class="col-lg-4 mb-4">
                              <div class="squad-card">
                                  <div class="squad-header">
                                      <img src="./assets/image/ball.png" class="squad-logo" />
                                      <h2 class="squad-name">Vgp Riders</h2>
                                      <div class="squad-meta">Gobi • Founded 2008</div>
                                      <div class="squad-meta-caption mt-2">Caption <i class="fa-solid fa-angles-right"></i> <span style="text-decoration: underline;">Lohit</span></div>

                                  </div>

                                  <div class="squad-content">
                                      <div class="squad-section-title">Team Squad</div>

                                      <div class="row g-3">
                                          <!-- First 4 players (always visible) -->
                                          <div class="col-6 col-sm-4 col-md-4">
                                              <div class="squad-player" data-player='{"name":"Virat Kohli","role":"Batsman","matches":220,"runs":7263,"avg":37.3,"sr":130,"photo":"https://randomuser.me/api/portraits/men/22.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/22.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Virat Kohli</div>
                                                  <div class="squad-player-role">Batsman</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4">
                                              <div class="squad-player" data-player='{"name":"Glenn Maxwell","role":"All-rounder","matches":110,"runs":2300,"wickets":45,"photo":"https://randomuser.me/api/portraits/men/33.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/33.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Glenn Maxwell</div>
                                                  <div class="squad-player-role">All-rounder</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4">
                                              <div class="squad-player" data-player='{"name":"Mohammed Siraj","role":"Bowler","matches":75,"wickets":95,"eco":8.2,"photo":"https://randomuser.me/api/portraits/men/44.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/44.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">M. Siraj</div>
                                                  <div class="squad-player-role">Bowler</div>
                                              </div>
                                          </div>


                                          <!-- Additional players (hidden by default) -->

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Faf du Plessis","role":"Batsman","matches":180,"runs":5600,"avg":35,"sr":132,"photo":"https://randomuser.me/api/portraits/men/55.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/55.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Faf du Plessis</div>
                                                  <div class="squad-player-role">Batsman</div>
                                              </div>
                                          </div>


                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Dinesh Karthik","role":"Wicketkeeper","matches":150,"runs":3500,"sr":135,"photo":"https://randomuser.me/api/portraits/men/66.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/66.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Dinesh Karthik</div>
                                                  <div class="squad-player-role">Wicketkeeper</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Wanindu Hasaranga","role":"Bowler","matches":50,"wickets":70,"eco":7.5,"photo":"https://randomuser.me/api/portraits/men/77.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/77.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">W. Hasaranga</div>
                                                  <div class="squad-player-role">Bowler</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Josh Hazlewood","role":"Bowler","matches":80,"wickets":110,"eco":7.8,"photo":"https://randomuser.me/api/portraits/men/88.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/88.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">J. Hazlewood</div>
                                                  <div class="squad-player-role">Bowler</div>
                                              </div>
                                          </div>

                                          <div class="col-6 col-sm-4 col-md-4 additional-player d-none">
                                              <div class="squad-player" data-player='{"name":"Shahbaz Ahmed","role":"All-rounder","matches":40,"runs":800,"wickets":25,"photo":"https://randomuser.me/api/portraits/men/99.jpg"}'>
                                                  <img src="https://randomuser.me/api/portraits/men/99.jpg" class="squad-player-photo" />
                                                  <div class="squad-player-name">Shahbaz Ahmed</div>
                                                  <div class="squad-player-role">All-rounder</div>
                                              </div>
                                          </div>
                                      </div>

                                      <div class="text-end mt-3">
                                          <button class="btn btn-sm btn-primary view-squad-btn">
                                              <i class="fa-solid fa-chevron-down"></i> View Full Squad
                                          </button>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>

              <!-- Modal -->
              <div
                  class="modal fade squad-modal"
                  id="playerModal"
                  tabindex="-1"
                  aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                          <div class="modal-header">
                              <h5 class="modal-title" id="playerModalLabel"></h5>
                              <button
                                  type="button"
                                  class="btn-close btn-close-white"
                                  data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                              <img src="" id="modalPlayerPhoto" class="squad-modal-photo" />
                              <div class="squad-player-stats" id="playerStats"></div>
                          </div>
                      </div>
                  </div>
              </div>


          </div>
      </section>

      <script>
          document.querySelectorAll(".squad-player").forEach((card) => {
              card.addEventListener("click", () => {
                  const player = JSON.parse(card.getAttribute("data-player"));
                  const modal = new bootstrap.Modal(
                      document.getElementById("playerModal")
                  );

                  document.getElementById("playerModalLabel").textContent = player.name;
                  document.getElementById("modalPlayerPhoto").src = player.photo;

                  let statsHTML = "";
                  if (player.role === "Batsman") {
                      statsHTML = `
                                        <div class="squad-stat-item">
                                        <div class="squad-stat-label">Matches</div>
                                        <div class="squad-stat-value">${player.matches}</div>
                                        </div>
                                        <div class="squad-stat-item">
                                        <div class="squad-stat-label">Runs</div>
                                        <div class="squad-stat-value">${player.runs}</div>
                                        </div>
                                        <div class="squad-stat-item">
                                        <div class="squad-stat-label">Average</div>
                                        <div class="squad-stat-value">${player.avg}</div>
                                        </div>
                                        <div class="squad-stat-item">
                                        <div class="squad-stat-label">Strike Rate</div>
                                        <div class="squad-stat-value">${player.sr}</div>
                                        </div>
                                    `;
                  } else if (player.role === "Bowler") {
                      statsHTML = `
                                        <div class="squad-stat-item">
                                        <div class="squad-stat-label">Matches</div>
                                        <div class="squad-stat-value">${player.matches}</div>
                                        </div>
                                        <div class="squad-stat-item">
                                        <div class="squad-stat-label">Wickets</div>
                                        <div class="squad-stat-value">${player.wickets}</div>
                                        </div>
                                        <div class="squad-stat-item">
                                        <div class="squad-stat-label">Economy</div>
                                        <div class="squad-stat-value">${player.eco}</div>
                                        </div>
                                    `;
                  } else {
                      statsHTML = `
                                        <div class="squad-stat-item">
                                        <div class="squad-stat-label">Matches</div>
                                        <div class="squad-stat-value">${player.matches}</div>
                                        </div>
                                        <div class="squad-stat-item">
                                        <div class="squad-stat-label">Runs</div>
                                        <div class="squad-stat-value">${player.runs}</div>
                                        </div>
                                        <div class="squad-stat-item">
                                        <div class="squad-stat-label">Wickets</div>
                                        <div class="squad-stat-value">${player.wickets}</div>
                                        </div>
                                    `;
                  }

                  document.getElementById("playerStats").innerHTML = statsHTML;
                  modal.show();
              });
          });
      </script>

      <script>
          document.addEventListener('DOMContentLoaded', function() {
              const viewSquadBtn = document.querySelector('.view-squad-btn');
              const additionalPlayers = document.querySelectorAll('.additional-player');
              let isFullSquadVisible = false;

              viewSquadBtn.addEventListener('click', function() {
                  isFullSquadVisible = !isFullSquadVisible;

                  additionalPlayers.forEach(player => {
                      if (isFullSquadVisible) {
                          player.classList.remove('d-none');
                          viewSquadBtn.innerHTML = '<i class="fa-solid fa-angle-up"></i> Hide Squad';
                          viewSquadBtn.classList.remove('btn-primary');
                          viewSquadBtn.classList.add('btn-primary');
                      } else {
                          player.classList.add('d-none');
                          viewSquadBtn.innerHTML = '<i class="fa-solid fa-chevron-down"></i> View Full Squad';
                          viewSquadBtn.classList.remove('btn-primary');
                          viewSquadBtn.classList.add('btn-primary');
                      }
                  });
              });
          });
      </script>


      <script src="<?= base_url('assets/js/landing.js') ?>"></script>