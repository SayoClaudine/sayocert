<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SayoCert Home</title>
</head>
<body>

    <h1>Welcome to SayoCert!</h1>

    <p>
        Your one-stop solution for Internship Attestation Generation and Verification.
        This system streamlines attestation generation by automating the process,
        minimizing errors, and reducing processing time. SAYOCERT enhances trust,
        ensures accuracy, and provides secure, verifiable, professionally managed internship documentation.
    </p>

    <button type="button">
        <a href="./authentication/register.php">Get Started</a>
    </button>

    <h2>About Us</h2>
    <p>
        SayoCert is dedicated to helping students and institutions manage internships efficiently.
        Our platform ensures that every internship is properly documented, certified, and easily verifiable.
    </p>

    <h2>System Highlights</h2>
    <ul>
        <li>Automated Attestation Generation</li>
        <li>Standardized and professional certificate formatting</li>
        <li>Secure storage of generated attestations</li>
        <li>Fast retrieval and re-issuance of attestations</li>
        <li>Reduces manual paperwork and processing time</li>
    </ul>

    <h2>Our Services</h2>
    <ul>
        <li>Student Internship Registration</li>
        <li>Certificate and Attestation Generation</li>
        <li>Verification of Internship Documents</li>
        <li>Portfolio Submission Tracking</li>
        <li>Secure Internship Record Management</li>
    </ul>

    <h2>Mission</h2>
    <p>
        Our mission is to simplify the internship certification process, 
        ensuring accuracy, security, and efficiency for students, organizations, and institutions.
    </p>

    <h2>Get in Touch</h2>
    <p>
        Welcome! We’d love to hear from you. Whether you have a question, a project idea, 
        or just want to say "hi", feel free to reach out using any of the options below.
    </p>

    <ul>
        <li><a href="https://wa.me/672719975" target="_blank">WhatsApp</a></li>
        <li><a href="mailto:sayoclaudine@gmail.com">Email</a></li>
        <li><a href="https://github.com/SayoClaudine" target="_blank">GitHub</a></li>
    </ul>

    <h2>Contact Address</h2>
    <p>
        SayoCert Headquarters<br>
        Yaounde, Cameroon<br>
        Phone: +237 672 719 975<br>
        Email: sayoclaudine@gmail.com
    </p>

    <h2>Testimonials</h2>
    <p>
        "SayoCert made getting my internship attestation so easy and reliable!" - Student A<br>
        "A secure and efficient way to track student internships." - Institution B
    </p>

    <h2>FAQ</h2>
    <ul>
        <li>How do I register? – Click "Get Started" and fill the student registration form.</li>
        <li>Can I verify my attestation? – Yes, all certificates are verifiable through SayoCert.</li>
        <li>Is my data secure? – Absolutely, we ensure confidentiality and secure storage.</li>
    </ul>

</body>
</html>









<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SayoCert Home</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; color: #333; background: #f8f9fc; }

        /* NAV */
        nav {
            background: #1a237e; padding: 16px 60px;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100;
        }
        nav .logo { color: #fff; font-size: 24px; font-weight: 800; }
        nav .logo span { color: #90caf9; }
        nav a { color: #cce; text-decoration: none; margin-left: 24px; font-size: 14px; }
        nav a:hover { color: #fff; }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #1a237e 0%, #283593 50%, #1565c0 100%);
            color: white; text-align: center; padding: 110px 40px 90px;
        }
        .hero h1 { font-size: 52px; font-weight: 800; margin-bottom: 20px; line-height: 1.2; }
        .hero h1 span { color: #90caf9; }
        .hero p { font-size: 18px; max-width: 680px; margin: 0 auto 36px; color: #c5cae9; line-height: 1.7; }
        .hero-btn {
            display: inline-block; background: #90caf9; color: #1a237e;
            padding: 14px 40px; border-radius: 50px; font-weight: 700; font-size: 16px;
            text-decoration: none; transition: all 0.3s;
        }
        .hero-btn:hover { background: #fff; transform: translateY(-2px); }

        /* SECTIONS */
        section { padding: 80px 60px; }
        section:nth-child(even) { background: #fff; }
        .section-label { text-align: center; font-size: 13px; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: #1565c0; margin-bottom: 12px; }
        .section-title { text-align: center; font-size: 34px; font-weight: 800; color: #1a237e; margin-bottom: 50px; }

        /* CARDS GRID */
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 28px; max-width: 1100px; margin: 0 auto; }
        .card { background: #fff; border-radius: 16px; padding: 36px 28px; box-shadow: 0 4px 24px rgba(0,0,0,0.07); border-top: 4px solid #1565c0; transition: transform 0.2s; }
        .card:hover { transform: translateY(-6px); }
        .card .icon { font-size: 36px; margin-bottom: 16px; }
        .card h3 { font-size: 18px; font-weight: 700; color: #1a237e; margin-bottom: 10px; }
        .card p { font-size: 14px; color: #666; line-height: 1.6; }

        /* ABOUT */
        .about-inner { display: flex; align-items: center; gap: 60px; max-width: 1000px; margin: 0 auto; flex-wrap: wrap; }
        .about-text { flex: 1; min-width: 280px; font-size: 17px; color: #555; line-height: 1.8; }
        .about-badge { background: linear-gradient(135deg, #1a237e, #1565c0); color: white; border-radius: 20px; padding: 40px 50px; text-align: center; }
        .about-badge .big { font-size: 48px; font-weight: 800; }
        .about-badge .small { font-size: 13px; opacity: 0.8; }

        /* MISSION */
        .mission-box { max-width: 750px; margin: 0 auto; background: linear-gradient(135deg, #e8eaf6, #e3f2fd); border-radius: 20px; padding: 50px; text-align: center; }
        .mission-box p { font-size: 19px; color: #1a237e; line-height: 1.8; font-style: italic; }

        /* TESTIMONIALS */
        .testimonial-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; max-width: 900px; margin: 0 auto; }
        .testimonial { background: #fff; border-radius: 16px; padding: 32px; box-shadow: 0 4px 20px rgba(0,0,0,0.07); position: relative; }
        .testimonial::before { content: '"'; font-size: 80px; color: #90caf9; position: absolute; top: -10px; left: 20px; line-height: 1; font-family: Georgia, serif; }
        .testimonial p { font-size: 15px; color: #555; line-height: 1.7; padding-top: 30px; }
        .testimonial .author { margin-top: 16px; font-weight: 700; color: #1a237e; font-size: 14px; }

        /* FAQ */
        .faq-list { max-width: 750px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px; }
        .faq-item { background: #fff; border-radius: 12px; padding: 24px 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border-left: 4px solid #1565c0; }
        .faq-item h4 { font-size: 16px; color: #1a237e; margin-bottom: 8px; }
        .faq-item p { font-size: 14px; color: #666; }

        /* CONTACT */
        .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; max-width: 900px; margin: 0 auto; }
        .contact-card { background: #fff; border-radius: 16px; padding: 32px 24px; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.07); text-decoration: none; color: inherit; transition: transform 0.2s; display: block; }
        .contact-card:hover { transform: translateY(-4px); }
        .contact-card .cicon { font-size: 32px; margin-bottom: 12px; }
        .contact-card h4 { font-size: 16px; font-weight: 700; color: #1a237e; margin-bottom: 6px; }
        .contact-card p { font-size: 13px; color: #888; }

        /* FOOTER */
        footer { background: #1a237e; color: #c5cae9; text-align: center; padding: 32px 20px; font-size: 14px; }
        footer strong { color: #fff; }

        @media (max-width: 600px) {
            .hero h1 { font-size: 34px; }
            section { padding: 60px 24px; }
            nav { padding: 16px 24px; }
        }
    </style>
</head>
<body>

<nav>
    <div class="logo">Sayo<span>Cert</span></div>
    <div>
        <a href="#highlights">Features</a>
        <a href="#services">Services</a>
        <a href="#contact">Contact</a>
        <a href="./authentication/register.php" style="background:#90caf9;color:#1a237e;padding:8px 20px;border-radius:50px;font-weight:700;margin-left:16px;">Get Started</a>
    </div>
</nav>

<div class="hero">
    <h1>Welcome to <span>SayoCert</span> 🎓</h1>
    <p>Your one-stop solution for Internship Attestation Generation and Verification. Automate the process, minimize errors, and reduce processing time.</p>
    <a class="hero-btn" href="./authentication/register.php">Get Started →</a>
</div>

<section id="highlights" style="background:#f8f9fc;">
    <div class="section-label">What We Offer</div>
    <div class="section-title">System Highlights</div>
    <div class="grid-3">
        <div class="card"><div class="icon">⚡</div><h3>Automated Generation</h3><p>Instantly generate professional internship attestations without manual effort or delays.</p></div>
        <div class="card"><div class="icon">📄</div><h3>Standardized Formatting</h3><p>Every certificate follows a consistent, professional format accepted by institutions.</p></div>
        <div class="card"><div class="icon">🔒</div><h3>Secure Storage</h3><p>All attestations are securely stored and easily retrievable at any time.</p></div>
        <div class="card"><div class="icon">🔄</div><h3>Fast Re-issuance</h3><p>Need a copy? Retrieve and re-issue any attestation in seconds.</p></div>
        <div class="card"><div class="icon">📉</div><h3>Less Paperwork</h3><p>Reduce manual processing time and eliminate redundant documentation steps.</p></div>
        <div class="card"><div class="icon">✅</div><h3>Verifiable Certificates</h3><p>Every certificate issued through SayoCert can be independently verified.</p></div>
    </div>
</section>

<section style="background:#fff;">
    <div class="section-label">Who We Are</div>
    <div class="section-title">About SayoCert</div>
    <div class="about-inner">
        <div class="about-text">SayoCert is dedicated to helping students and institutions manage internships efficiently. Our platform ensures that every internship is properly documented, certified, and easily verifiable — giving students, organizations, and academic institutions peace of mind.</div>
        <div class="about-badge">
            <div class="big">100%</div>
            <div class="small">Secure & Verifiable<br>Attestations</div>
        </div>
    </div>
</section>

<section id="services" style="background:#f8f9fc;">
    <div class="section-label">What We Do</div>
    <div class="section-title">Our Services</div>
    <div class="grid-3">
        <div class="card"><div class="icon">🧑‍🎓</div><h3>Student Registration</h3><p>Register students and their internship details quickly and accurately.</p></div>
        <div class="card"><div class="icon">📜</div><h3>Certificate Generation</h3><p>Generate official internship attestations with one click.</p></div>
        <div class="card"><div class="icon">🔍</div><h3>Document Verification</h3><p>Verify the authenticity of any internship document issued through SayoCert.</p></div>
        <div class="card"><div class="icon">📁</div><h3>Portfolio Tracking</h3><p>Track and manage portfolio submissions throughout the internship period.</p></div>
        <div class="card"><div class="icon">🗄️</div><h3>Record Management</h3><p>Securely maintain all internship records in one organized system.</p></div>
    </div>
</section>

<section style="background:#fff;">
    <div class="section-label">Our Purpose</div>
    <div class="section-title">Our Mission</div>
    <div class="mission-box">
        <p>"Our mission is to simplify the internship certification process, ensuring accuracy, security, and efficiency for students, organizations, and institutions."</p>
    </div>
</section>

<section style="background:#f8f9fc;">
    <div class="section-label">What People Say</div>
    <div class="section-title">Testimonials</div>
    <div class="testimonial-grid">
        <div class="testimonial">
            <p>SayoCert made getting my internship attestation so easy and reliable! I had my certificate within minutes.</p>
            <div class="author">— Student A</div>
        </div>
        <div class="testimonial">
            <p>A secure and efficient way to track student internships. Highly recommended for any institution.</p>
            <div class="author">— Institution B</div>
        </div>
    </div>
</section>

<section style="background:#fff;">
    <div class="section-label">Got Questions?</div>
    <div class="section-title">FAQ</div>
    <div class="faq-list">
        <div class="faq-item"><h4>How do I register?</h4><p>Click "Get Started" at the top and fill out the student registration form.</p></div>
        <div class="faq-item"><h4>Can I verify my attestation?</h4><p>Yes! All certificates issued through SayoCert are fully verifiable on our platform.</p></div>
        <div class="faq-item"><h4>Is my data secure?</h4><p>Absolutely. We ensure complete confidentiality and use secure storage for all data.</p></div>
    </div>
</section>

<section id="contact" style="background:#f8f9fc;">
    <div class="section-label">Reach Out</div>
    <div class="section-title">Get in Touch</div>
    <div class="contact-grid">
        <a class="contact-card" href="https://wa.me/672719975" target="_blank"><div class="cicon">💬</div><h4>WhatsApp</h4><p>+237 672 719 975</p></a>
        <a class="contact-card" href="mailto:sayoclaudine@gmail.com"><div class="cicon">📧</div><h4>Email</h4><p>sayoclaudine@gmail.com</p></a>
        <a class="contact-card" href="https://github.com/SayoClaudine" target="_blank"><div class="cicon">💻</div><h4>GitHub</h4><p>@SayoClaudine</p></a>
        <div class="contact-card"><div class="cicon">📍</div><h4>Address</h4><p>Yaounde, Cameroon</p></div>
    </div>
</section>

<footer>
    <p><strong>SayoCert</strong> &copy; 2025 · Yaounde, Cameroon · Built with ❤️ by Claudine</p>
</footer>

</body>
</html>