<?php
$pageTitle = 'Contact Us - Junoob AL Doha Trading';
require_once 'includes/db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
$success = $error = '';
if($_SERVER['REQUEST_METHOD']==='POST') {
  $name=sanitize($_POST['name']??''); $email=sanitize($_POST['email']??'');
  $phone=sanitize($_POST['phone']??''); $subject=sanitize($_POST['subject']??'');
  $message=sanitize($_POST['message']??'');
  if($name && $email && $message) {
    $stmt=$pdo->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$email,$phone,$subject,$message]);
    $success='Thank you! Your message has been sent. We will contact you soon.';
  } else { $error='Please fill in all required fields.'; }
}
require_once 'includes/header.php'; ?>
<div class="page-header"><div class="container page-header-content"><h1 class="page-title">Contact Us</h1><div class="breadcrumb-custom"><a href="index.php">Home</a><span>/</span><span class="breadcrumb-current">Contact</span></div></div></div>
<section class="section"><div class="container">
  <div class="row g-5">
    <div class="col-lg-5">
      <h2 style="font-family:'Playfair Display',serif;margin-bottom:24px;">Get In Touch</h2>
      <p style="color:var(--text-light);margin-bottom:32px;">We'd love to hear from you. Send us a message or reach out via WhatsApp for instant support.</p>
      <?php foreach([['📍','Address','Al Wakra, Doha, Qatar'],['📞','Phone','+974-55123456'],['💬','WhatsApp','+974-55123456'],['📧','Email','info@junoob.com'],['🕐','Working Hours','Sat-Thu: 8AM - 10PM']] as $c): ?>
      <div class="footer-contact-item mb-4"><div class="footer-contact-icon" style="width:48px;height:48px;border-radius:12px;background:rgba(200,151,58,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;"><?= $c[0] ?></div><div><div class="footer-contact-label"><?= $c[1] ?></div><div style="font-size:15px;color:var(--text-dark);font-weight:500;"><?= $c[2] ?></div></div></div>
      <?php endforeach; ?>
      <a href="https://wa.me/97455123456?text=Hi! I'd like to inquire about your products." target="_blank" class="btn-primary-custom" style="background:linear-gradient(135deg,#25D366,#128C7E);width:100%;justify-content:center;padding:14px;">
        <i class="bi bi-whatsapp me-2"></i>Chat on WhatsApp Now
      </a>
    </div>
    <div class="col-lg-7">
      <div class="p-5 rounded-4" style="background:var(--white);border:1px solid var(--border);box-shadow:var(--shadow-md);">
        <h3 style="font-family:'Playfair Display',serif;margin-bottom:24px;">Send a Message</h3>
        <?php if($success): ?><div class="alert alert-success rounded-3"><?= $success ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger rounded-3"><?= $error ?></div><?php endif; ?>
        <form method="POST">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label-custom">Full Name *</label><input type="text" name="name" class="form-control-custom" placeholder="Your name" required></div>
            <div class="col-md-6"><label class="form-label-custom">Email Address *</label><input type="email" name="email" class="form-control-custom" placeholder="your@email.com" required></div>
            <div class="col-md-6"><label class="form-label-custom">Phone Number</label><input type="tel" name="phone" class="form-control-custom" placeholder="+974-xxxxxxxx"></div>
            <div class="col-md-6"><label class="form-label-custom">Subject</label>
              <select name="subject" class="form-control-custom">
                <option>General Inquiry</option><option>Product Information</option><option>Order Support</option><option>Delivery Inquiry</option><option>Bulk/Wholesale Order</option><option>Complaint</option>
              </select>
            </div>
            <div class="col-12"><label class="form-label-custom">Message *</label><textarea name="message" class="form-control-custom" rows="5" placeholder="How can we help you?" required></textarea></div>
            <div class="col-12"><button type="submit" class="btn-primary-custom w-100 justify-content-center py-3"><i class="bi bi-send me-2"></i>Send Message</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- Map -->
  <div class="mt-5 rounded-4 overflow-hidden" style="border:2px solid var(--border);">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115785.30552783577!2d51.40964936640625!3d25.2854473!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e45c534ffdce87f%3A0x1cfa88cf812b4032!2sDoha%2C%20Qatar!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s" width="100%" height="350" style="border:0;display:block;" allowfullscreen loading="lazy"></iframe>
  </div>
</div></section>
<?php require_once 'includes/footer.php'; ?>
