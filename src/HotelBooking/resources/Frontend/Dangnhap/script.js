// Đăng nhập - JavaScript

document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('form');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const phone = document.getElementById('phone').value;
            const password = document.getElementById('password').value;
            
            // Validation
            if (!phone) {
                alert('Vui lòng nhập số điện thoại!');
                return;
            }
            
            if (!validatePhone(phone)) {
                alert('Số điện thoại không hợp lệ! Vui lòng nhập đúng định dạng.');
                return;
            }
            
            if (!password) {
                alert('Vui lòng nhập mật khẩu!');
                return;
            }
            
            if (password.length < 6) {
                alert('Mật khẩu phải có ít nhất 6 ký tự!');
                return;
            }
            
            // Simulate login
            console.log('Đăng nhập với:', { phone, password });
            alert('Đăng nhập thành công!');
            
            // Redirect to home page
            // window.location.href = '../Trangchu/code.html';
        });
    }
    
    // Phone number validation
    function validatePhone(phone) {
        const phoneRegex = /(84|0[3|5|7|8|9])+([0-9]{8})\b/;
        return phoneRegex.test(phone);
    }
    
    // Toggle password visibility
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        // Add eye icon functionality if needed
    }
    
    // Auto-format phone number
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 10) {
                value = value.slice(0, 10);
            }
            e.target.value = value;
        });
    }
});
