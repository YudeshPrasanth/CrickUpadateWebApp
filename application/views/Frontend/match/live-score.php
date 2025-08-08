      <link href="<?= base_url('assets/css/match.css') ?>" rel="stylesheet" />


      <section class="hero-section live-match-section py-5">
          <div class="container">
              <div class="row justify-content-center">
                  <div class="common-text-heading w-100 text-center mb-4">
                      <h2 class="underline-heading position-relative d-inline-block pb-2">Live Match</h2>
                      <h4 class="section-subtitle-mainplayer text-muted mt-3">
                          Live Broadcast: Updates, Analysis & Reactions
                      </h4>
                  </div>

                  <!-- Main Match Card -->
                  <div class="col-lg-6 col-md-10 col-sm-12 mb-4">
                      <div class="card match-card p-4 shadow-lg border-0" id="mainMatchCard">
                          <div class="row">
                              <div class="col-md-12">
                                  <div class="d-flex justify-content-between align-items-center mb-3">
                                      <div class="team-info d-flex align-items-center">
                                          <img src="https://flagsapi.com/IN/flat/48.png" alt="India" class="team-flag me-2" width="32">
                                          <div class="team-name text-primary text-team" id="team1">India</div>
                                      </div>
                                      <div class="score text-team" id="score1">254/6 (50)</div>
                                  </div>

                                  <div class="d-flex justify-content-between align-items-center mb-3">
                                      <div class="team-info d-flex align-items-center">
                                          <img src="https://flagsapi.com/AU/flat/48.png" alt="Australia" class="team-flag me-2" width="32">
                                          <div class="team-name text-danger text-team" id="team2">Australia</div>
                                      </div>
                                      <div class="score text-team" id="score2">250/10 (48.3)</div>
                                  </div>

                                  <div class="match-progress-bar mb-3">
                                      <div class="progress" style="height: 6px;">
                                          <div class="progress-bar bg-danger" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                      </div>
                                  </div>

                                  <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                      <div>
                                          <span class="badge bg-danger text-white pulse-animation">LIVE</span>
                                          <small class="ms-2 text-muted" id="overs">ODI • Narendra Modi Stadium, Ahmedabad</small>
                                      </div>
                                      <div class="status text-success fw-bold" id="status">India won by 4 runs</div>
                                  </div>
                              </div>

                              <div class="col-md-12 d-flex align-items-center justify-content-center mt-4">
                                  <div class="text-center">
                                      <button class="btn btn-primary view-more-btn" id="viewMoreBtn">
                                          <i class="fas fa-chevron-down me-2"></i> View More
                                      </button>
                                  </div>
                              </div>
                          </div>

                          <!-- Expanded Content (Hidden by default) -->
                          <div class="expanded-content mt-4" id="expandedContent" style="display: none;">
                              <div class="card border-0 shadow-sm">
                                  <div class="card-header-main bg-white">
                                      <ul class="nav nav-tabs nav-justified" id="matchDetailTabs" role="tablist">
                                          <li class="nav-item" role="presentation">
                                              <button class="nav-link active" id="summary-tab" data-bs-toggle="tab" data-bs-target="#summary-tab-pane" type="button" role="tab">Summary</button>
                                          </li>
                                          <li class="nav-item" role="presentation">
                                              <button class="nav-link" id="scorecard-tab" data-bs-toggle="tab" data-bs-target="#scorecard-tab-pane" type="button" role="tab">Scorecard</button>
                                          </li>
                                          <li class="nav-item" role="presentation">
                                              <button class="nav-link" id="commentary-tab" data-bs-toggle="tab" data-bs-target="#commentary-tab-pane" type="button" role="tab">Commentary</button>
                                          </li>
                                      </ul>
                                  </div>
                                  <div class="card-body p-0">
                                      <div class="tab-content p-3" id="matchDetailTabsContent">
                                          <!-- Summary Tab -->
                                          <div class="tab-pane fade show active" id="summary-tab-pane" role="tabpanel" aria-labelledby="summary-tab">
                                              <h5 class="mb-3">Match Highlights</h5>
                                              <ul class="list-unstyled match-highlights">
                                                  <li class="mb-2 d-flex">
                                                      <span class="badge bg-light text-dark me-2">46.5</span>
                                                      <span>Wicket! Starc bowls Kohli for 85. India 210/5</span>
                                                  </li>
                                                  <li class="mb-2 d-flex">
                                                      <span class="badge bg-light text-dark me-2">37.2</span>
                                                      <span>Fifty for Kohli! His 65th in ODIs</span>
                                                  </li>
                                                  <li class="mb-2 d-flex">
                                                      <span class="badge bg-light text-dark me-2">28.4</span>
                                                      <span>Six! Rohit smashes Hazlewood over long-on</span>
                                                  </li>
                                                  <li class="mb-2 d-flex">
                                                      <span class="badge bg-light text-dark me-2">Aus 43.5</span>
                                                      <span>Wicket! Jadeja gets Smith LBW for 47</span>
                                                  </li>
                                              </ul>

                                              <h5 class="mt-4 mb-3">Key Performers</h5>
                                              <div class="row">
                                                  <div class="col-md-6">
                                                      <div class="player-card p-3 mb-3 bg-light rounded">
                                                          <div class="d-flex align-items-center">
                                                              <div class="player-img me-3">
                                                                  <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                      <span class="text-white fw-bold">VK</span>
                                                                  </div>
                                                              </div>
                                                              <div>
                                                                  <h6 class="mb-0">Virat Kohli</h6>
                                                                  <small class="text-muted">85 runs (116 balls)</small>
                                                              </div>
                                                          </div>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-6">
                                                      <div class="player-card p-3 mb-3 bg-light rounded">
                                                          <div class="d-flex align-items-center">
                                                              <div class="player-img me-3">
                                                                  <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                      <span class="text-white fw-bold">JB</span>
                                                                  </div>
                                                              </div>
                                                              <div>
                                                                  <h6 class="mb-0">Jasprit Bumrah</h6>
                                                                  <small class="text-muted">3/42 (10 overs)</small>
                                                              </div>
                                                          </div>
                                                      </div>
                                                  </div>

                                                  <!-- Player of the Match -->
                                                  <div class="bg-light p-4 rounded border border-light">
                                                      <div class="d-flex align-items-center">
                                                          <div class="me-3">
                                                              <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                                  <i class="fas fa-medal text-white fs-4"></i>
                                                              </div>
                                                          </div>
                                                          <div>
                                                              <h6 class="mb-0">Player of the Match: Jasprit Bumrah</h6>
                                                              <small class="text-muted">For his match-winning spell: 3/42</small>
                                                          </div>
                                                      </div>
                                                  </div>

                                                  <!-- Match Result -->
                                                  <div class="alert alert-danger justify-content-center d-flex mt-4" role="alert">
                                                      <span class="fw-bold">India won the match by 3 wickets </span> <span class="ms-1">2 balls remaining.</span>
                                                  </div>


                                              </div>
                                          </div>

                                          <!-- Scorecard Tab -->
                                          <div class="tab-pane fade" id="scorecard-tab-pane" role="tabpanel" aria-labelledby="scorecard-tab">
                                              <div class="row">
                                                  <div class="col-md-12">
                                                      <h6 class="text-primary mb-3">India 254/6 (50 overs)</h6>
                                                      <div class="table-responsive mb-4">
                                                          <table class="table table-sm table-hover">
                                                              <thead class="table-light">
                                                                  <tr>
                                                                      <th>Batsman</th>
                                                                      <th>R</th>
                                                                      <th>B</th>
                                                                      <th>4s</th>
                                                                      <th>6s</th>
                                                                      <th>SR</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody>
                                                                  <tr>
                                                                      <td>Rohit Sharma c Smith b Cummins</td>
                                                                      <td>47</td>
                                                                      <td>31</td>
                                                                      <td>4</td>
                                                                      <td>3</td>
                                                                      <td>151.6</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td>Virat Kohli b Starc</td>
                                                                      <td>85</td>
                                                                      <td>116</td>
                                                                      <td>6</td>
                                                                      <td>0</td>
                                                                      <td>73.2</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td colspan="6" class="text-end fw-bold">Extras: 12 (b 1, lb 3, w 8, nb 0)</td>
                                                                  </tr>
                                                              </tbody>
                                                          </table>
                                                      </div>

                                                      <!-- Australia Bowlers -->
                                                      <h6 class="text-secondary mb-3">Australia Bowling</h6>
                                                      <div class="table-responsive mb-5">
                                                          <table class="table table-sm table-hover">
                                                              <thead class="table-light">
                                                                  <tr>
                                                                      <th>Bowler</th>
                                                                      <th>O</th>
                                                                      <th>M</th>
                                                                      <th>R</th>
                                                                      <th>W</th>
                                                                      <th>Eco</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody>
                                                                  <tr>
                                                                      <td>Pat Cummins</td>
                                                                      <td>10</td>
                                                                      <td>1</td>
                                                                      <td>55</td>
                                                                      <td>2</td>
                                                                      <td>5.5</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td>Mitchell Starc</td>
                                                                      <td>10</td>
                                                                      <td>0</td>
                                                                      <td>42</td>
                                                                      <td>1</td>
                                                                      <td>4.2</td>
                                                                  </tr>
                                                              </tbody>
                                                          </table>
                                                      </div>
                                                  </div>

                                                  <div class="col-md-12">
                                                      <h6 class="text-danger mb-3">Australia 250/10 (48.3 overs)</h6>
                                                      <div class="table-responsive mb-4">
                                                          <table class="table table-sm table-hover">
                                                              <thead class="table-light">
                                                                  <tr>
                                                                      <th>Batsman</th>
                                                                      <th>R</th>
                                                                      <th>B</th>
                                                                      <th>4s</th>
                                                                      <th>6s</th>
                                                                      <th>SR</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody>
                                                                  <tr>
                                                                      <td>David Warner lbw b Bumrah</td>
                                                                      <td>15</td>
                                                                      <td>18</td>
                                                                      <td>2</td>
                                                                      <td>0</td>
                                                                      <td>83.3</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td>Marnus Labuschagne c Iyer b Jadeja</td>
                                                                      <td>58</td>
                                                                      <td>72</td>
                                                                      <td>5</td>
                                                                      <td>1</td>
                                                                      <td>80.5</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td colspan="6" class="text-end fw-bold">Extras: 9 (b 0, lb 2, w 7, nb 0)</td>
                                                                  </tr>
                                                              </tbody>
                                                          </table>
                                                      </div>

                                                      <!-- India Bowlers -->
                                                      <h6 class="text-secondary mb-3">India Bowling</h6>
                                                      <div class="table-responsive">
                                                          <table class="table table-sm table-hover">
                                                              <thead class="table-light">
                                                                  <tr>
                                                                      <th>Bowler</th>
                                                                      <th>O</th>
                                                                      <th>M</th>
                                                                      <th>R</th>
                                                                      <th>W</th>
                                                                      <th>Eco</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody>
                                                                  <tr>
                                                                      <td>Jasprit Bumrah</td>
                                                                      <td>10</td>
                                                                      <td>0</td>
                                                                      <td>42</td>
                                                                      <td>3</td>
                                                                      <td>4.2</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td>Ravindra Jadeja</td>
                                                                      <td>10</td>
                                                                      <td>1</td>
                                                                      <td>38</td>
                                                                      <td>2</td>
                                                                      <td>3.8</td>
                                                                  </tr>
                                                              </tbody>
                                                          </table>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>

                                          <!-- Commentary Tab -->
                                          <div class="tab-pane fade" id="commentary-tab-pane" role="tabpanel" aria-labelledby="commentary-tab">
                                              <div class="commentary-item p-3 border-bottom">
                                                  <div class="d-flex justify-content-between">
                                                      <span class="badge bg-light text-dark">48.6</span>
                                                      <small class="text-muted">2 mins ago</small>
                                                  </div>
                                                  <p class="mt-2 mb-0">Bumrah to Cummins,<span class="text-danger"> OUT! </span>Caught at deep midwicket! India win by 4 runs! What a thrilling finish to this match. The crowd erupts as Bumrah finishes with 3/42.</p>
                                              </div>
                                              <div class="commentary-item p-3 border-bottom">
                                                  <div class="d-flex justify-content-between">
                                                      <span class="badge bg-light text-dark">48.5</span>
                                                      <small class="text-muted">4 mins ago</small>
                                                  </div>
                                                  <p class="mt-2 mb-0">Bumrah to Cummins,<span class="text-success"> DOT BALL! </span>Perfect yorker! 6 needed off 1 ball now.</p>
                                              </div>
                                              <div class="text-center mt-3">
                                                  <button class="btn btn-sm btn-outline-primary">Load More Commentary</button>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>

                              <div class="text-center mt-3">
                                  <button class="btn btn-sm btn-outline-secondary view-less-btn" id="viewLessBtn" style="display: none;">
                                      <i class="fas fa-chevron-up me-1"></i> Show Less
                                  </button>
                              </div>
                          </div>
                      </div>
                  </div>


                  <!-- Main Match Card -->
                  <div class="col-lg-6 col-md-10 col-sm-12 mb-4">
                      <div class="card match-card p-4 shadow-lg border-0" id="mainMatchCard">
                          <div class="row">
                              <div class="col-md-12">
                                  <div class="d-flex justify-content-between align-items-center mb-3">
                                      <div class="team-info d-flex align-items-center">
                                          <img src="https://flagsapi.com/IN/flat/48.png" alt="India" class="team-flag me-2" width="32">
                                          <div class="team-name text-primary text-team" id="team1">India</div>
                                      </div>
                                      <div class="score text-team" id="score1">254/6 (50)</div>
                                  </div>

                                  <div class="d-flex justify-content-between align-items-center mb-3">
                                      <div class="team-info d-flex align-items-center">
                                          <img src="https://flagsapi.com/AU/flat/48.png" alt="Australia" class="team-flag me-2" width="32">
                                          <div class="team-name text-danger text-team" id="team2">Australia</div>
                                      </div>
                                      <div class="score text-team" id="score2">250/10 (48.3)</div>
                                  </div>

                                  <div class="match-progress-bar mb-3">
                                      <div class="progress" style="height: 6px;">
                                          <div class="progress-bar bg-danger" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                      </div>
                                  </div>

                                  <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                      <div>
                                          <span class="badge bg-danger text-white pulse-animation">LIVE</span>
                                          <small class="ms-2 text-muted" id="overs">ODI • Narendra Modi Stadium, Ahmedabad</small>
                                      </div>
                                      <div class="status text-success fw-bold" id="status">India won by 4 runs</div>
                                  </div>
                              </div>

                              <div class="col-md-12 d-flex align-items-center justify-content-center mt-4">
                                  <div class="text-center">
                                      <button class="btn btn-primary view-more-btn" id="viewMoreBtn">
                                          <i class="fas fa-chevron-down me-2"></i> View More
                                      </button>
                                  </div>
                              </div>
                          </div>

                          <!-- Expanded Content (Hidden by default) -->
                          <div class="expanded-content mt-4" id="expandedContent" style="display: none;">
                              <div class="card border-0 shadow-sm">
                                  <div class="card-header-main bg-white">
                                      <ul class="nav nav-tabs nav-justified" id="matchDetailTabs" role="tablist">
                                          <li class="nav-item" role="presentation">
                                              <button class="nav-link active" id="summary-tab" data-bs-toggle="tab" data-bs-target="#summary-tab-pane" type="button" role="tab">Summary</button>
                                          </li>
                                          <li class="nav-item" role="presentation">
                                              <button class="nav-link" id="scorecard-tab" data-bs-toggle="tab" data-bs-target="#scorecard-tab-pane" type="button" role="tab">Scorecard</button>
                                          </li>
                                          <li class="nav-item" role="presentation">
                                              <button class="nav-link" id="commentary-tab" data-bs-toggle="tab" data-bs-target="#commentary-tab-pane" type="button" role="tab">Commentary</button>
                                          </li>
                                      </ul>
                                  </div>
                                  <div class="card-body p-0">
                                      <div class="tab-content p-3" id="matchDetailTabsContent">
                                          <!-- Summary Tab -->
                                          <div class="tab-pane fade show active" id="summary-tab-pane" role="tabpanel" aria-labelledby="summary-tab">
                                              <h5 class="mb-3">Match Highlights</h5>
                                              <ul class="list-unstyled match-highlights">
                                                  <li class="mb-2 d-flex">
                                                      <span class="badge bg-light text-dark me-2">46.5</span>
                                                      <span>Wicket! Starc bowls Kohli for 85. India 210/5</span>
                                                  </li>
                                                  <li class="mb-2 d-flex">
                                                      <span class="badge bg-light text-dark me-2">37.2</span>
                                                      <span>Fifty for Kohli! His 65th in ODIs</span>
                                                  </li>
                                                  <li class="mb-2 d-flex">
                                                      <span class="badge bg-light text-dark me-2">28.4</span>
                                                      <span>Six! Rohit smashes Hazlewood over long-on</span>
                                                  </li>
                                                  <li class="mb-2 d-flex">
                                                      <span class="badge bg-light text-dark me-2">Aus 43.5</span>
                                                      <span>Wicket! Jadeja gets Smith LBW for 47</span>
                                                  </li>
                                              </ul>

                                              <h5 class="mt-4 mb-3">Key Performers</h5>
                                              <div class="row">
                                                  <div class="col-md-6">
                                                      <div class="player-card p-3 mb-3 bg-light rounded">
                                                          <div class="d-flex align-items-center">
                                                              <div class="player-img me-3">
                                                                  <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                      <span class="text-white fw-bold">VK</span>
                                                                  </div>
                                                              </div>
                                                              <div>
                                                                  <h6 class="mb-0">Virat Kohli</h6>
                                                                  <small class="text-muted">85 runs (116 balls)</small>
                                                              </div>
                                                          </div>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-6">
                                                      <div class="player-card p-3 mb-3 bg-light rounded">
                                                          <div class="d-flex align-items-center">
                                                              <div class="player-img me-3">
                                                                  <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                      <span class="text-white fw-bold">JB</span>
                                                                  </div>
                                                              </div>
                                                              <div>
                                                                  <h6 class="mb-0">Jasprit Bumrah</h6>
                                                                  <small class="text-muted">3/42 (10 overs)</small>
                                                              </div>
                                                          </div>
                                                      </div>
                                                  </div>

                                                  <!-- Player of the Match -->
                                                  <div class="bg-light p-4 rounded border border-light">
                                                      <div class="d-flex align-items-center">
                                                          <div class="me-3">
                                                              <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                                  <i class="fas fa-medal text-white fs-4"></i>
                                                              </div>
                                                          </div>
                                                          <div>
                                                              <h6 class="mb-0">Player of the Match: Jasprit Bumrah</h6>
                                                              <small class="text-muted">For his match-winning spell: 3/42</small>
                                                          </div>
                                                      </div>
                                                  </div>

                                                  <!-- Match Result -->
                                                  <div class="alert alert-danger justify-content-center d-flex mt-4" role="alert">
                                                      <span class="fw-bold">India won the match by 3 wickets </span> <span class="ms-1">2 balls remaining.</span>
                                                  </div>


                                              </div>
                                          </div>

                                          <!-- Scorecard Tab -->
                                          <div class="tab-pane fade" id="scorecard-tab-pane" role="tabpanel" aria-labelledby="scorecard-tab">
                                              <div class="row">
                                                  <div class="col-md-12">
                                                      <h6 class="text-primary mb-3">India 254/6 (50 overs)</h6>
                                                      <div class="table-responsive mb-4">
                                                          <table class="table table-sm table-hover">
                                                              <thead class="table-light">
                                                                  <tr>
                                                                      <th>Batsman</th>
                                                                      <th>R</th>
                                                                      <th>B</th>
                                                                      <th>4s</th>
                                                                      <th>6s</th>
                                                                      <th>SR</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody>
                                                                  <tr>
                                                                      <td>Rohit Sharma c Smith b Cummins</td>
                                                                      <td>47</td>
                                                                      <td>31</td>
                                                                      <td>4</td>
                                                                      <td>3</td>
                                                                      <td>151.6</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td>Virat Kohli b Starc</td>
                                                                      <td>85</td>
                                                                      <td>116</td>
                                                                      <td>6</td>
                                                                      <td>0</td>
                                                                      <td>73.2</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td colspan="6" class="text-end fw-bold">Extras: 12 (b 1, lb 3, w 8, nb 0)</td>
                                                                  </tr>
                                                              </tbody>
                                                          </table>
                                                      </div>

                                                      <!-- Australia Bowlers -->
                                                      <h6 class="text-secondary mb-3">Australia Bowling</h6>
                                                      <div class="table-responsive mb-5">
                                                          <table class="table table-sm table-hover">
                                                              <thead class="table-light">
                                                                  <tr>
                                                                      <th>Bowler</th>
                                                                      <th>O</th>
                                                                      <th>M</th>
                                                                      <th>R</th>
                                                                      <th>W</th>
                                                                      <th>Eco</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody>
                                                                  <tr>
                                                                      <td>Pat Cummins</td>
                                                                      <td>10</td>
                                                                      <td>1</td>
                                                                      <td>55</td>
                                                                      <td>2</td>
                                                                      <td>5.5</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td>Mitchell Starc</td>
                                                                      <td>10</td>
                                                                      <td>0</td>
                                                                      <td>42</td>
                                                                      <td>1</td>
                                                                      <td>4.2</td>
                                                                  </tr>
                                                              </tbody>
                                                          </table>
                                                      </div>
                                                  </div>

                                                  <div class="col-md-12">
                                                      <h6 class="text-danger mb-3">Australia 250/10 (48.3 overs)</h6>
                                                      <div class="table-responsive mb-4">
                                                          <table class="table table-sm table-hover">
                                                              <thead class="table-light">
                                                                  <tr>
                                                                      <th>Batsman</th>
                                                                      <th>R</th>
                                                                      <th>B</th>
                                                                      <th>4s</th>
                                                                      <th>6s</th>
                                                                      <th>SR</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody>
                                                                  <tr>
                                                                      <td>David Warner lbw b Bumrah</td>
                                                                      <td>15</td>
                                                                      <td>18</td>
                                                                      <td>2</td>
                                                                      <td>0</td>
                                                                      <td>83.3</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td>Marnus Labuschagne c Iyer b Jadeja</td>
                                                                      <td>58</td>
                                                                      <td>72</td>
                                                                      <td>5</td>
                                                                      <td>1</td>
                                                                      <td>80.5</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td colspan="6" class="text-end fw-bold">Extras: 9 (b 0, lb 2, w 7, nb 0)</td>
                                                                  </tr>
                                                              </tbody>
                                                          </table>
                                                      </div>

                                                      <!-- India Bowlers -->
                                                      <h6 class="text-secondary mb-3">India Bowling</h6>
                                                      <div class="table-responsive">
                                                          <table class="table table-sm table-hover">
                                                              <thead class="table-light">
                                                                  <tr>
                                                                      <th>Bowler</th>
                                                                      <th>O</th>
                                                                      <th>M</th>
                                                                      <th>R</th>
                                                                      <th>W</th>
                                                                      <th>Eco</th>
                                                                  </tr>
                                                              </thead>
                                                              <tbody>
                                                                  <tr>
                                                                      <td>Jasprit Bumrah</td>
                                                                      <td>10</td>
                                                                      <td>0</td>
                                                                      <td>42</td>
                                                                      <td>3</td>
                                                                      <td>4.2</td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td>Ravindra Jadeja</td>
                                                                      <td>10</td>
                                                                      <td>1</td>
                                                                      <td>38</td>
                                                                      <td>2</td>
                                                                      <td>3.8</td>
                                                                  </tr>
                                                              </tbody>
                                                          </table>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>

                                          <!-- Commentary Tab -->
                                          <div class="tab-pane fade" id="commentary-tab-pane" role="tabpanel" aria-labelledby="commentary-tab">
                                              <div class="commentary-item p-3 border-bottom">
                                                  <div class="d-flex justify-content-between">
                                                      <span class="badge bg-light text-dark">48.6</span>
                                                      <small class="text-muted">2 mins ago</small>
                                                  </div>
                                                  <p class="mt-2 mb-0">Bumrah to Cummins,<span class="text-danger"> OUT! </span>Caught at deep midwicket! India win by 4 runs! What a thrilling finish to this match. The crowd erupts as Bumrah finishes with 3/42.</p>
                                              </div>
                                              <div class="commentary-item p-3 border-bottom">
                                                  <div class="d-flex justify-content-between">
                                                      <span class="badge bg-light text-dark">48.5</span>
                                                      <small class="text-muted">4 mins ago</small>
                                                  </div>
                                                  <p class="mt-2 mb-0">Bumrah to Cummins,<span class="text-success"> DOT BALL! </span>Perfect yorker! 6 needed off 1 ball now.</p>
                                              </div>
                                              <div class="text-center mt-3">
                                                  <button class="btn btn-sm btn-outline-primary">Load More Commentary</button>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>

                              <div class="text-center mt-3">
                                  <button class="btn btn-sm btn-outline-secondary view-less-btn" id="viewLessBtn" style="display: none;">
                                      <i class="fas fa-chevron-up me-1"></i> Show Less
                                  </button>
                              </div>
                          </div>
                      </div>
                  </div>



              </div>
          </div>
      </section>

      <script src="<?= base_url('assets/js/landing.js') ?>"></script>