// Trang chủ - JavaScript

// Xử lý form tìm kiếm khách sạn
document.addEventListener('DOMContentLoaded', function() {
    const searchButton = document.querySelector('.booking-form-container button');
    
    if (searchButton) {
        searchButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            const checkinDate = document.querySelector('input[type="date"]:first-of-type').value;
            const checkoutDate = document.querySelector('input[type="date"]:last-of-type').value;
            const guests = document.querySelector('input[placeholder*="người lớn"]').value;
            
            if (!checkinDate || !checkoutDate) {
                alert('Vui lòng chọn ngày nhận và trả phòng!');
                return;
            }
            
            if (new Date(checkinDate) >= new Date(checkoutDate)) {
                alert('Ngày trả phòng phải sau ngày nhận phòng!');
                return;
            }
            
            console.log('Tìm kiếm với:', {
                checkin: checkinDate,
                checkout: checkoutDate,
                guests: guests
            });
            
            alert('Đang tìm kiếm khách sạn phù hợp...');
        });
    }
    
    // Smooth scroll cho các liên kết
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Animation khi scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.destination-card, .testimonial-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
});
