document.querySelectorAll('.gallery-image-wrapper').forEach(wrapper => {
            const overlay = wrapper.querySelector('.edit-icon-overlay');
            const fileInput = wrapper.querySelector('.hidden-file-input');
            const image = wrapper.querySelector('.gallery-image');

            if (overlay && fileInput && image) {
                overlay.addEventListener('click', function(e) {
                    e.preventDefault(); 
                    e.stopPropagation();
                    fileInput.click();
                });

                fileInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            image.src = e.target.result; 
                        };
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            }
        });

