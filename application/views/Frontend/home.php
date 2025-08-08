<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <!-- Text Content -->
            <div class="col-lg-6 col-md-6 hero-content mb-5 mb-md-0">
                <div class="hero-content">
                    <h1 class="hero-title">
                        It’s More Than a Game — It’s the <span>Legacy</span> of Every
                        Player
                    </h1>

                    <p class="hero-subtitle">
                        Your ultimate destination for live scores, breaking news,
                        in-depth statistics, and expert analysis from tournaments around
                        the globe.
                    </p>
                </div>

                <div class="btn-wrapper mt-3">
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-explore btn-lg">
                        <i class="fas fa-play-circle me-2"></i>Explore Live Matches
                    </a>
                </div>
            </div>

            <!-- Image Gallery -->
            <div class="col-lg-6 col-md-6">
                <div class="row g-4">
                    <div class="col-md-8">
                        <img
                            src="./assets/image/bowler.jpeg"
                            class="img-common-hero"
                            alt="Batsman hitting a shot" />
                    </div>
                    <div class="col-md-4">
                        <div class="para-hero-common">
                            <i class="fas fa-quote-left quote-icon open"></i>
                            <div>
                                Cricket isn't just a game—it's an emotion that unites
                                millions
                            </div>
                            <i class="fas fa-quote-right quote-icon close"></i>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="para-hero-common">
                            <i class="fas fa-quote-left quote-icon open"></i>
                            <div>Every run, every wicket—pure drama on the pitch</div>
                            <i class="fas fa-quote-right quote-icon close"></i>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <img
                            src="./assets/image/batter1.jpg"
                            class="img-common-hero"
                            alt="Cricket bowler in action" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="match-cards-container">
    <div class="common-text-heading">
        <h2 class="text-center underline-heading">Last Match</h2>
    </div>
    <div class="owl-carousel owl-theme">
        <!-- Match Card 1 -->
        <div class="match-card">
            <div class="match-header">
                <span class="match-league">T20 Premier League</span>
                <span class="match-date">15 July 2024</span>
            </div>

            <div class="teams-container">
                <div class="team">
                    <img
                        src="./assets/image/logo-back.png"
                        alt="VGP Rider"
                        class="team-logo" />
                    <h3 class="team-name">VGP Rider</h3>
                    <div class="team-score win">187/5</div>
                </div>

                <div class="vs-divider"><span>VS</span></div>

                <div class="team">
                    <img
                        src="./assets/image/logo2.back.png"
                        alt="Mumbai Strikers"
                        class="team-logo" />
                    <h3 class="team-name">Mumbai Strikers</h3>
                    <div class="team-score lose">165/8</div>
                </div>
            </div>

            <div class="match-footer">
                <span class="match-result text-center">VGP Rider won by <span class="span-win-by">22 runs</span></span>
            </div>
        </div>

        <!-- Match Card 2 -->
        <div class="match-card">
            <div class="match-header">
                <span class="match-league">T20 Premier League</span>
                <span class="match-date">16 July 2024</span>
            </div>

            <div class="teams-container">
                <div class="team">
                    <img
                        src="./assets/image/logo-back.png"
                        alt="VGP Rider"
                        class="team-logo" />
                    <h3 class="team-name">VGP Rider</h3>
                    <div class="team-score">-/-</div>
                </div>

                <div class="vs-divider"><span>VS</span></div>

                <div class="team">
                    <img
                        src="./assets/image/logo2.back.png"
                        alt="Delhi Challengers"
                        class="team-logo" />
                    <h3 class="team-name">Delhi Challengers</h3>
                    <div class="team-score">-/-</div>
                </div>
            </div>

            <div class="match-footer">
                <span class="match-result">Upcoming Match</span>
            </div>
        </div>
    </div>

    <div class="common-text-heading mt-4">
        <h2 class="text-center underline-heading">Our Tips</h2>
    </div>

    <div class="mt-4">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-dumbbell"></i>
                        <!-- Representing cricket training -->
                    </div>
                    <div class="feature-title">Batting & Bowling Training</div>
                    <div class="feature-description">
                        Improve your batting and bowling with daily practice and expert
                        tips.
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-people-group"></i>
                        <!-- Representing team play -->
                    </div>
                    <div class="feature-title">Team Matches</div>
                    <div class="feature-description">
                        Join cricket matches and play as a team.
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-child-reaching"></i>
                        <!-- Junior focus -->
                    </div>
                    <div class="feature-title">Junior Training</div>
                    <div class="feature-description">
                        Special cricket coaching for kids and teens.
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                        <!-- Representing excellence/achievement -->
                    </div>
                    <div class="feature-title">Performance Focus</div>
                    <div class="feature-description">
                        Train to win and improve your game at every level.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cricket-bg position-relative">
    <div class="cricket-ball cricket-ball-left"></div>
    <div class="cricket-ball cricket-ball-right"></div>

    <div class="container text-center">
        <h2 class="fw-bold mb-5 para-bg-heading">Feel the Joy of Cricket</h2>
        <p class="para-bg-main">
            <span>Cricket is more than just a game</span> — <br />
            it's fun, excitement, and friendship.<br />
            Whether you're playing in the streets or on the field,<br />
            every ball brings a new story.
        </p>
        <a href="#fun-moments" class="btn btn-primary fw-semibold">Share Your Moments</a>
    </div>
</section>

<section class="mt-3">
    <div class="container">
        <div class="row">
            <div class="common-text-heading w-100 text-center">
                <h2 class="underline-heading">Our Articles</h2>
                <h4 class="section-subtitle-mainplayer">Player of the Week</h4>
            </div>

            <!-- Main Player Card -->
            <div class="col-md-6 mt-5 player-card">
                <img
                    src="./assets/image/best-opner.jpg"
                    class="player-image-main img-fluid"
                    alt="Cricket Bowler" />
                <h4 class="player-name">Rohit Sharma</h4>
                <p class="player-description">
                    Rohit loves playing cricket and always gives his best. As an
                    opening batsman, he plays with confidence and tries to score
                    quickly. His performance has impressed many people, and he enjoys
                    every moment on the field.
                </p>
                <ul class="player-info list-unstyled">
                    <li><strong>Position:</strong> <span>Opening Batsman</span></li>
                    <li>
                        <strong>Top Score:</strong> <span>102 runs (28 balls)</span>
                    </li>
                    <li>
                        <strong>Strength:</strong> <span>Hitting big shots early</span>
                    </li>
                </ul>
            </div>

            <div class="col-md-1"></div>

            <!-- Other Players in Grid -->
            <div class="col-md-5">
                <!-- Reusable Player Rows -->
                <div class="row player-row">
                    <div class="col-md-6 mt-4">
                        <img
                            src="./assets/image/best-batter.jpg"
                            class="player-image img-fluid"
                            alt="Cricket Batter" />
                    </div>
                    <div class="col-md-6">
                        <h4 class="player-name">Virat Kholi</h4>
                        <ul class="player-info list-unstyled">
                            <li>
                                <strong>Position:</strong> <span>Middle Order Batsman</span>
                            </li>
                            <li>
                                <strong>Top Score:</strong> <span>89 runs (30 balls)</span>
                            </li>
                            <li>
                                <strong>Strength:</strong>
                                <span>Consistent boundary hitter</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="row player-row">
                    <div class="col-md-6">
                        <img
                            src="./assets/image/best-allrounder.webp"
                            class="player-image img-fluid"
                            alt="Cricket All-Rounder" />
                    </div>
                    <div class="col-md-6">
                        <h4 class="player-name">Hardik pandya</h4>
                        <ul class="player-info list-unstyled">
                            <li><strong>Position:</strong> <span>All-rounder</span></li>
                            <li>
                                <strong>Top Score:</strong> <span>72 runs + 3 wickets</span>
                            </li>
                            <li>
                                <strong>Strength:</strong>
                                <span>Balanced in batting & bowling</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="row player-row">
                    <div class="col-md-6">
                        <img
                            src="./assets/image/best-bowler.webp"
                            class="player-image img-fluid"
                            alt="Cricket Bowler" />
                    </div>
                    <div class="col-md-6">
                        <h4 class="player-name">Bumrah</h4>
                        <ul class="player-info list-unstyled">
                            <li><strong>Position:</strong> <span>Bowler</span></li>
                            <li>
                                <strong>Top Performance:</strong>
                                <span>5 wickets (4 overs)</span>
                            </li>
                            <li>
                                <strong>Strength:</strong> <span>Speed & accuracy</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="team-section">
    <div class="container">
        <div class="common-text-heading w-100 text-center">
            <h2 class="underline-heading">Our Team</h2>
        </div>
        <div class="owl-carousel owl-theme team-carousel">
            <!-- 11 Players -->
            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/rahul.jpeg"
                        class="team-img"
                        alt="Narendra" />
                </div>
                <h5 class="text-black">Narendra Prasanth</h5>
                <p>Opening Batsman</p>
            </div>

            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/virat.jpeg"
                        class="team-img"
                        alt="Gowtham" />
                </div>
                <h5 class="text-black">Gowtham</h5>
                <p>Middle Order Batsman</p>
            </div>

            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/hardik.webp"
                        class="team-img"
                        alt="Ajay" />
                </div>
                <h5 class="text-black">Ajay</h5>
                <p>All-Rounder</p>
            </div>

            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/boom.webp"
                        class="team-img"
                        alt="Saran" />
                </div>
                <h5 class="text-black">Saran</h5>
                <p>Fast Bowler</p>
            </div>

            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/dhoni.jpg"
                        class="team-img"
                        alt="Raj" />
                </div>
                <h5 class="text-black">Raj</h5>
                <p>Wicket Keeper</p>
            </div>

            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/kuldhip.jpeg"
                        class="team-img"
                        alt="Vijay" />
                </div>
                <h5 class="text-black">Vijay</h5>
                <p>Leg Spinner</p>
            </div>

            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/jadu.webp"
                        class="team-img"
                        alt="Kumar" />
                </div>
                <h5 class="text-black">Kumar</h5>
                <p>Off Spinner</p>
            </div>

            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/surya.webp"
                        class="team-img"
                        alt="Mani" />
                </div>
                <h5 class="text-black">Mani</h5>
                <p>Middle Order Batsman</p>
            </div>

            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/rahul.jpeg"
                        class="team-img"
                        alt="Siva" />
                </div>
                <h5 class="text-black">Siva</h5>
                <p>middl order batsman</p>
            </div>

            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/rirappunt.avif"
                        class="team-img"
                        alt="Naveen" />
                </div>
                <h5 class="text-black">Naveen</h5>
                <p>Left-Handed Batsman</p>
            </div>

            <div class="team-item text-center">
                <div class="team-img-container">
                    <img
                        src="./assets/image/our-player/rohit.webp"
                        class="team-img"
                        alt="Arun" />
                </div>
                <h5 class="text-black">Arun</h5>
                <p>Captain</p>
            </div>
        </div>
    </div>
</section>