  <!-- Main Dashboard -->

  <div class="container mt-4">
      <p>Welcome, <?= isset($email) ? $email : 'Guest'; ?>!</p>
      <p>This is your dashboard.</p>
  </div>


  <div class="container my-4">
      <div class="row g-4">
          <!-- Live Match -->
          <div class="col-md-6">
              <div class="card">
                  <div class="card-header d-flex justify-content-between">
                      <span>India vs Australia</span>
                      <span class="badge bg-danger live-badge">LIVE</span>
                  </div>
                  <div class="card-body text-center">
                      <h5>IND: <span id="liveScore">122/2</span> (15.3)</h5>
                      <div class="progress mb-2">
                          <div class="progress-bar bg-success" id="progressBar" style="width: 60%"></div>
                      </div>
                      <p class="text-muted">Target: 180 • Required: 58 in 27 balls</p>
                      <button class="btn btn-sm btn-accent">View Live</button>
                  </div>
              </div>
          </div>

          <!-- Upcoming Match -->
          <div class="col-md-6">
              <div class="card">
                  <div class="card-header">Upcoming: ENG vs NZ</div>
                  <div class="card-body text-center">
                      <p>Today • 7:30 PM IST</p>
                      <p class="text-muted">Venue: Lord's, London</p>
                      <button class="btn btn-outline-secondary btn-sm">Set Reminder</button>
                  </div>
              </div>
          </div>

          <!-- Top Players -->
          <div class="col-md-6">
              <div class="card">
                  <div class="card-header"><i class="fas fa-trophy me-2"></i>Top Players</div>
                  <div class="card-body">
                      <table class="table table-hover align-middle">
                          <thead>
                              <tr>
                                  <th>Player</th>
                                  <th>Team</th>
                                  <th>Runs</th>
                                  <th>Wickets</th>
                              </tr>
                          </thead>
                          <tbody>
                              <tr>
                                  <td><img src="https://randomuser.me/api/portraits/men/11.jpg" class="player-img me-2"> Virat</td>
                                  <td>IND</td>
                                  <td>410</td>
                                  <td>-</td>
                              </tr>
                              <tr>
                                  <td><img src="https://randomuser.me/api/portraits/men/12.jpg" class="player-img me-2"> Maxwell</td>
                                  <td>AUS</td>
                                  <td>345</td>
                                  <td>-</td>
                              </tr>
                              <tr>
                                  <td><img src="https://randomuser.me/api/portraits/men/13.jpg" class="player-img me-2"> Rashid</td>
                                  <td>AFG</td>
                                  <td>65</td>
                                  <td>14</td>
                              </tr>
                          </tbody>
                      </table>
                  </div>
              </div>
          </div>

          <!-- Tournament Stats -->
          <div class="col-md-6">
              <div class="card">
                  <div class="card-header"><i class="fas fa-chart-line me-2"></i>Stats</div>
                  <div class="card-body">
                      <h6>Most Runs</h6>
                      <div class="mb-3">
                          <div class="d-flex align-items-center">
                              <img src="https://randomuser.me/api/portraits/men/11.jpg" class="player-img me-3">
                              <div class="flex-grow-1">
                                  <div class="d-flex justify-content-between"><span>Virat</span><strong>410</strong></div>
                                  <div class="progress mt-1">
                                      <div class="progress-bar bg-success" style="width: 100%"></div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <h6>Most Wickets</h6>
                      <div>
                          <div class="d-flex align-items-center">
                              <img src="https://randomuser.me/api/portraits/men/13.jpg" class="player-img me-3">
                              <div class="flex-grow-1">
                                  <div class="d-flex justify-content-between"><span>Rashid</span><strong>14</strong></div>
                                  <div class="progress mt-1">
                                      <div class="progress-bar bg-primary" style="width: 100%"></div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>