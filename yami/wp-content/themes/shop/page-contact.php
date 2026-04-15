<?php get_header(); ?>

<section id="page-header">
    <h2>Liên Hệ</h2>
    <p>Chúng tôi luôn sẵn sàng hỗ trợ bạn</p>
</section>

<section id="contact-detais" class="section-p1">
    <div class="details">
        <h2>Liên Hệ Với Chúng Tôi</h2>
        <ul>
            <li><i class="fas fa-map-marker-alt"></i>
                <p>123 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh</p>
            </li>
            <li><i class="fas fa-phone"></i>
                <p>(028) 1234 5678</p>
            </li>
            <li><i class="fas fa-envelope"></i>
                <p>contact@yami.vn</p>
            </li>
            <li><i class="fas fa-clock"></i>
                <p>8:00 - 22:00, Thứ 2 - Chủ Nhật</p>
            </li>
        </ul>
    </div>
    <div class="map">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.4245898390!2d106.70268!3d10.7740!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTDCsDQ2JzI2LjQiTiAxMDbCsDQyJzA5LjciRQ!5e0!3m2!1svi!2svn!4v1234567890"
            width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
    </div>
</section>

<section id="form-details" class="section-p1">
    <form>
        <span>Để lại tin nhắn</span>
        <h2>Gửi Tin Nhắn Cho Chúng Tôi</h2>
        <input type="text" placeholder="Họ và tên của bạn">
        <input type="email" placeholder="Email của bạn">
        <input type="text" placeholder="Chủ đề">
        <textarea rows="8" placeholder="Nội dung tin nhắn..."></textarea>
        <button type="submit">Gửi Tin Nhắn</button>
    </form>
    <div class="people">
        <div>
            <img src="<?php echo THEME_URL ?>/image/people-image/p1.png" alt="">
            <p><span>Nguyễn Văn A</span>Nhân viên hỗ trợ khách hàng. Luôn sẵn sàng giúp đỡ bạn!</p>
        </div>
        <div>
            <img src="<?php echo THEME_URL ?>/image/people-image/p2.png" alt="">
            <p><span>Trần Thị B</span>Tư vấn thời trang. Giúp bạn chọn được bộ đồ ưng ý nhất!</p>
        </div>
    </div>
</section>

<?php get_footer(); ?>