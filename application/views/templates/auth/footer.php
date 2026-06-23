					</div>
				</div>
			</div>
		</div>
	</main>

	<script src="<?= base_url('assets/js/app.js') ?>"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
	<?php if ($this->session->flashdata('error')): ?>
	Swal.fire({icon:'error',title:'Gagal!',text:'<?= addslashes($this->session->flashdata('error')) ?>',timer:3000,showConfirmButton:false});
	<?php endif; ?>
	</script>

	<script>
	function togglePassword() {

		let password = document.getElementById('password');
		let eyeIcon = document.getElementById('eyeIcon');

		if(password.type === 'password') {

			password.type = 'text';

			eyeIcon.classList.remove('fa-eye');
			eyeIcon.classList.add('fa-eye-slash');

		} else {

			password.type = 'password';

			eyeIcon.classList.remove('fa-eye-slash');
			eyeIcon.classList.add('fa-eye');

		}
	}
	</script>
</body>
</html>
