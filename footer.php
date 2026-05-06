
<footer class="footer">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <div class="footer-brand d-flex align-items-center gap-3 mb-3">
          <div class="brand-logo-icon">🌾</div>
          <div>
            <div class="brand-text-main">Junoob AL Doha</div>
            <div class="brand-text-sub">Qatar's Finest Foods</div>
          </div>
        </div>
        <p class="footer-desc">Premium quality food products sourced from the finest origins. We bring authentic Arabian flavors directly to your home in Qatar.</p>
        <div class="social-links">
          <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-link"><i class="bi bi-twitter-x"></i></a>
          <a href="https://wa.me/97455123456" class="social-link"><i class="bi bi-whatsapp"></i></a>
          <a href="#" class="social-link"><i class="bi bi-tiktok"></i></a>
        </div>
      </div>
      <div class="col-lg-2 col-md-4">
        <h5 class="footer-heading">Quick Links</h5>
        <ul class="footer-links">
          <li><a href="index.php"><i class="bi bi-chevron-right"></i>Home</a></li>
          <li><a href="products.php"><i class="bi bi-chevron-right"></i>Products</a></li>
          <li><a href="cart.php"><i class="bi bi-chevron-right"></i>Cart</a></li>
          <li><a href="wishlist.php"><i class="bi bi-chevron-right"></i>Wishlist</a></li>
          <li><a href="contact.php"><i class="bi bi-chevron-right"></i>Contact Us</a></li>
          <li><a href="login.php"><i class="bi bi-chevron-right"></i>Login / Register</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-4">
        <h5 class="footer-heading">Categories</h5>
        <ul class="footer-links">
          <li><a href="products.php?cat=grains-rice"><i class="bi bi-chevron-right"></i>Grains & Rice</a></li>
          <li><a href="products.php?cat=spices"><i class="bi bi-chevron-right"></i>Spices</a></li>
          <li><a href="products.php?cat=dry-fruits"><i class="bi bi-chevron-right"></i>Dry Fruits</a></li>
          <li><a href="products.php?cat=specialty-foods"><i class="bi bi-chevron-right"></i>Specialty Foods</a></li>
        </ul>
      </div>
      <div class="col-lg-4 col-md-4">
        <h5 class="footer-heading">Contact Us</h5>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <div>
            <div class="footer-contact-label">Address</div>
            <div class="footer-contact-info">Al Wakra, Doha, Qatar</div>
          </div>
        </div>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="bi bi-telephone-fill"></i></div>
          <div>
            <div class="footer-contact-label">Phone</div>
            <div class="footer-contact-info"><a href="tel:+97455123456" style="color:inherit;">+974-55123456</a></div>
          </div>
        </div>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="bi bi-whatsapp"></i></div>
          <div>
            <div class="footer-contact-label">WhatsApp</div>
            <div class="footer-contact-info"><a href="https://wa.me/97455123456" target="_blank" style="color:inherit;">+974-55123456</a></div>
          </div>
        </div>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="bi bi-envelope-fill"></i></div>
          <div>
            <div class="footer-contact-label">Email</div>
            <div class="footer-contact-info"><a href="mailto:info@junoob.com" style="color:inherit;">info@junoob.com</a></div>
          </div>
        </div>
        <div class="mt-3 p-3 rounded-3" style="background:rgba(200,151,58,0.1);border:1px solid rgba(200,151,58,0.2);">
          <div style="font-size:12px;color:var(--gold);font-weight:600;margin-bottom:6px;">📧 Subscribe for Offers</div>
          <form onsubmit="event.preventDefault();showToast('✅ Subscribed successfully!','success');this.reset();" class="d-flex gap-2">
            <input type="email" placeholder="Your email" class="form-control form-control-sm border-0" style="border-radius:50px;font-size:13px;" required>
            <button type="submit" class="btn btn-sm" style="background:var(--gold);color:var(--navy);border-radius:50px;padding:6px 14px;font-weight:700;white-space:nowrap;">Go</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
      <div class="footer-bottom-text">© <?= date('Y') ?> Junoob AL Doha Trading. All rights reserved.</div>
      <div class="d-flex align-items-center gap-3">
        <span class="footer-bottom-text">🔒 Secure Shopping</span>
        <span class="footer-bottom-text">Made with ❤️ in Qatar</span>
      </div>
    </div>
  </div>
</footer>

<div class="toast-container-custom"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
