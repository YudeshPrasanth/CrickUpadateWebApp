      <link href="<?= base_url('assets/css/log_reg.css') ?>" rel="stylesheet" />

      <div class="overlay"></div>

      <div class="cricket-form pulse justify-content-start">
        <div class="form-header">
          <h2><i class="fas fa-cricket"></i> Cricket Connect</h2>
          <i class="fas fa-baseball-bat-ball cricket-bat"></i>
        </div>

        <div class="form-body">
          <div class="form-tabs">
            <div class="form-tab active" id="loginTabBtn">Login</div>
            <div class="form-tab" id="registerTabBtn">Register</div>
          </div>


          <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
          <?php endif; ?>

          <!-- Login Form -->
          <form id="loginForm" action="<?= base_url('auth/login') ?>" method="post">
            <div class="form-group">
              <label for="registerEmail">Email</label>
              <input
                type="email"
                class="form-control"
                id="loginEmail"
                placeholder="your@email.com"
                name="email"
                value="<?= set_value('email') ?>"
                required />
              <?php echo form_error('email', '<div class="text-danger">', '</div>'); ?>
            </div>


            <div class="form-group">
              <label for="loginPassword">Password</label>
              <div class="input-group">
                <input
                  type="password"
                  class="form-control"
                  id="loginPassword"
                  placeholder="••••••••"
                  name="password"
                  required />
                <button
                  type="button"
                  class="password-toggle"
                  onclick="togglePassword('loginPassword')">
                  <i class="far fa-eye"></i>
                </button>
              </div>
              <div style="text-align: right; margin-top: 5px">
                <a href="#" style="font-size: 0.85rem; color: var(--cricket-blue)">Forgot password?</a>
              </div>
            </div>

            <button type="submit" name="submit" class="btn btn-primary" id="loginBtn">
              <span class="btn-text">Login</span>
            </button>

            <div class="form-footer">
              New to Cricket Connect?
              <a href="#" id="switchToRegisterLink">Create account</a>
            </div>
          </form>

          <!-- Register Form -->


          <form id="registerForm" class="hidden" action="<?= base_url('auth/register') ?>" method="post">
            <div class="form-group">
              <label for="registerName">Full Name</label>
              <input
                type="text"
                class="form-control"
                id="registerName"
                placeholder="Your full name"
                name="username"
                required />
            </div>

            <div class="form-group">
              <label for="registerEmail">Email</label>
              <input
                type="email"
                class="form-control"
                id="registerEmail"
                placeholder="your@email.com"
                name="email"
                required />
              <?php echo form_error('email', '<div class="text-danger">', '</div>'); ?>
            </div>

            <div class="form-group">
              <label for="registerPassword">Password</label>
              <div class="input-group">
                <input
                  type="password"
                  class="form-control"
                  id="registerPassword"
                  placeholder="••••••••"
                  name="password"
                  required
                  oninput="checkPasswordStrength(this.value)" />
                <button
                  type="button"
                  class="password-toggle"
                  onclick="togglePassword('registerPassword')"
                  name="submit">
                  <i class="far fa-eye"></i>
                </button>
              </div>
              <div
                class="strength-meter"
                id="strengthMeter"
                data-strength="0"></div>
              <small
                style="
                  display: block;
                  margin-top: 5px;
                  color: #6c757d;
                  font-size: 0.85rem;
                ">
                Minimum 8 characters with at least one number and special
                character
              </small>
            </div>

            <button type="submit" class="btn btn-secondary" id="registerBtn">
              <span class="btn-text">Create Account</span>
            </button>

            <div class="form-footer">
              Already have an account?
              <a href="#" id="switchToLoginLink">Sign in</a>
            </div>
          </form>
        </div>
      </div>


      <!-- Modal HTML -->
      <div class="modal fade" id="loginErrorModal" tabindex="-1" aria-labelledby="loginErrorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content cricket-themed-modal">
            <div class="modal-header">
              <h5 class="modal-title" id="loginErrorModalLabel">Login Error</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <?= $this->session->flashdata('login_error'); ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light w-50" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>


      <!-- Modal HTML -->
      <div class="modal fade" id="loginErrorPopup" tabindex="-1" aria-labelledby="loginErrorPopupLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content cricket-themed-modal">
            <div class="modal-header">
              <h5 class="modal-title" id="loginErrorPopupLabel">Login Error</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="loginErrorMessage">
              <!-- Error message will be injected here -->
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light w-50" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>




      <?php if ($this->session->flashdata('login_error')): ?>
        <script>
          document.addEventListener("DOMContentLoaded", function() {
            var loginErrorModal = new bootstrap.Modal(document.getElementById('loginErrorModal'));
            loginErrorModal.show();
          });
        </script>
      <?php endif; ?>



      <script src="<?= base_url('assets/js/log_reg.js') ?>"></script>