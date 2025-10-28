<div class="profile-container">
    <div class="profile-container-2">
        <div class="avatar-container">
            <div class="avatar-container-2">
                <img src="/public/assets/owlcat.webp" alt="Avatar" class="profile-avatar" />
            </div>
            <div class="profile-change-container">change avatar</div>
        </div>
        <div class="profile-details">
            <span class="profile-details-title">Profile Details</span>
            <div class="profile-details-2">
                <div class="profile-detail-labels">
                    <div class="profile-label-item">Name</div>
                    <div class="profile-label-item">Email</div>
                    <div class="profile-label-item">Password</div>
                    <div class="profile-label-item">Address</div>
                </div>
                <div class="profile-detail-values">
                    <div class="profile-value-item">John Doe
                        <a href="profile/edit-username">
                            <img src="/public/assets/edit-icon.png" alt="Edit" class="edit-icon" />
                        </a>
                    </div>
                    <div class="profile-value-item">johndoe@example.com</div>
                    <div class="profile-value-item">********<img src="/public/assets/edit-icon.png" alt="Edit" class="edit-icon" /></div>
                    <div class="profile-value-item">123 Main St, Anytown, USA<img src="/public/assets/edit-icon.png" alt="Edit" class="edit-icon" /></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
  const modal = document.getElementById('formModal');

  function openModal() {
    modal.style.display = 'flex';
  }

  function closeModal() {
    modal.style.display = 'none';
  }

  // Contoh aksi submit form
  document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault(); // mencegah reload page
    alert('Form submitted: ' + this.name.value + ', ' + this.email.value);
    closeModal(); // menutup modal setelah submit
  });
</script>




