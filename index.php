<?php
// index.php — portfolio + simple contact form
session_start();

$status = $_GET['status'] ?? '';
$msg    = $_GET['msg']    ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tamanna Jarin Tima - Software Engineer</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* =========================
       THEME TOKENS (Professional palette)
       ========================= */
    :root {
      --bg:#f5f7fb;           /* soft gray-blue */
      --text:#0f172a;         /* slate-900 */
      --card:#ffffff;         /* white */
      --accent:#1d4ed8;       /* blue-700 */
      --accent-600:#2563eb;   /* blue-600 */
      --muted:#64748b;        /* slate-500 */
      --ring:rgba(37,99,235,.2);
      --ring-soft:rgba(2,6,23,.06); /* subtle border */
      --surface:#f8fafc;      /* light surface */
      --success:#16a34a;
      --danger:#dc2626;

      --hover-text:#ffffff;
      --hover-bg:#1d4ed8;
    }
    body.dark {
      --bg:#0b1220;           /* deep navy */
      --text:#e5e7eb;         /* zinc-200 */
      --card:#111827;         /* near-black card */
      --accent:#60a5fa;       /* blue-400 */
      --accent-600:#3b82f6;   /* blue-500 */
      --muted:#9ca3af;        /* gray-400 */
      --ring:rgba(96,165,250,.25);
      --ring-soft:rgba(148,163,184,.15);
      --surface:#0f172a;
      --success:#22c55e;
      --danger:#ef4444;

      --hover-text:#0b1220;
      --hover-bg:#60a5fa;
    }

    /* =========================
       BASE STYLES
       ========================= */
    body{
      font-family:"Times New Roman", Times, serif;
      background:var(--bg);
      color:var(--text);
      line-height:1.65;
    }

    a{
      color:var(--accent-600);
      text-decoration:none;
      transition:color .2s ease;
    }
    a:hover{ color:var(--accent); text-decoration:underline; }

    /* =========================
       SIDEBAR
       ========================= */
    .sidebar{
      background:linear-gradient(180deg, var(--card), var(--surface));
      color:var(--text);
      min-height:100vh;
      padding:40px 25px;
      box-shadow:2px 0 12px var(--ring-soft);
      position:relative;
      border-right:1px solid var(--ring-soft);
    }

    .theme-toggle{
      position:absolute;
      top:16px; right:16px;
      background:var(--accent);
      color:#fff; border:0;
      padding:8px 14px;
      border-radius:999px;
      font-size:14px;
      cursor:pointer;
      box-shadow:0 8px 16px var(--ring);
      transition:transform .15s ease, box-shadow .15s ease, opacity .2s ease;
    }
    .theme-toggle:hover{ transform:translateY(-1px); box-shadow:0 12px 22px var(--ring); opacity:.95; }

    .profile-img{
      width:150px; height:150px; object-fit:cover; border-radius:50%;
      border:4px solid var(--accent);
      margin:20px 0;
      transition:transform .25s ease, box-shadow .25s ease, border-color .15s ease;
    }
    .profile-img:hover{ transform:scale(1.06); box-shadow:0 14px 28px var(--ring); border-color:var(--accent-600); }

    .info-list li{
      padding:8px 0;
      border-bottom:1px dashed var(--ring-soft);
    }
    .info-list li:last-child{ border-bottom:0; }

    /* =========================
       MAIN CONTENT
       ========================= */
    .main-content{
      background:var(--card);
      padding:48px 40px;
      border-radius:16px;
      box-shadow:0 16px 32px var(--ring-soft);
      border:1px solid var(--ring-soft);
    }

    .section{ margin-bottom:40px; }
    .section h3{
      display:flex; align-items:center; gap:10px;
      font-size:22px; margin-bottom:18px; font-weight:800; letter-spacing:.3px;
    }
    .section h3::before{
      content:""; display:inline-block; width:10px; height:10px; border-radius:2px;
      background:linear-gradient(180deg, var(--accent), var(--accent-600));
      box-shadow:0 0 0 4px var(--ring-soft);
    }

    /* Cards & Pills */
    .pill{
      display:inline-block; padding:6px 12px; border-radius:999px;
      background:var(--surface); border:1px solid var(--ring-soft);
      font-size:14px; margin:6px 6px 0 0; color:var(--text);
      transition:transform .15s ease, box-shadow .15s ease, background .15s ease, color .15s ease;
    }
    .pill:hover{ transform:translateY(-1px); box-shadow:0 10px 16px var(--ring-soft); background:var(--accent-600); color:var(--hover-text); }

    .project-item{
      background:var(--card);
      color:var(--text);
      padding:18px;
      border-radius:12px;
      margin-bottom:16px;
      border:1px solid var(--ring-soft);
      box-shadow:0 6px 14px var(--ring-soft);
      transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease, border-color .2s ease;
      position:relative;
    }
    .project-item::before{
      content:""; position:absolute; left:-1px; top:-1px; bottom:-1px; width:6px;
      border-radius:12px 0 0 12px;
      background:linear-gradient(180deg,var(--accent),var(--accent-600));
      opacity:.95;
    }
    .project-item:hover{
      transform:translateY(-4px);
      border-color:transparent;
      color:var(--hover-text);
      background:linear-gradient(180deg,var(--hover-bg),var(--accent-600));
      box-shadow:0 18px 32px var(--ring);
    }
    .project-item small{ color:var(--muted); }
    .project-item:hover small{ color:rgba(255,255,255,.9); }

    .contact-form-container{
      display:none;
      background:var(--card); padding:20px; border-radius:12px;
      box-shadow:0 0 20px var(--ring);
      margin-top:20px; border:1px solid var(--ring-soft);
    }
    .contact-form-container .form-control{
      border-radius:10px; border-color:var(--ring-soft);
    }
    .contact-form-container .form-control:focus{
      box-shadow:0 0 0 .25rem var(--ring);
      border-color:var(--accent);
    }

    .btn-primary{
      background:var(--accent);
      border-color:var(--accent);
      box-shadow:0 10px 18px var(--ring-soft);
      transition:transform .15s ease, box-shadow .15s ease, opacity .2s ease;
    }
    .btn-primary:hover{
      background:var(--accent-600); border-color:var(--accent-600);
      transform:translateY(-1px); box-shadow:0 16px 28px var(--ring);
    }

    .alert-success{ border-left:5px solid var(--success); }
    .alert-danger{ border-left:5px solid var(--danger); }

    #toTop{
      position:fixed; right:16px; bottom:16px; display:none; z-index:20;
      box-shadow:0 12px 24px var(--ring-soft);
    }

    /* ===== PRINT STYLES ===== */
    @media print {
      .sidebar, .theme-toggle, #toTop, #contactBtn, #showContact, #copyEmailBtn,
      .contact-form-container, .btn, .alert { display:none !important; }
      .main-content { box-shadow:none; border:0; padding:0; }
      body{ background:#fff !important; color:#000 !important; }
      a{ color:#000 !important; text-decoration:none; }
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <aside class="col-md-4 sidebar text-center">
        <button class="theme-toggle" id="themeBtn" aria-label="Toggle theme">🌙 Dark</button>

        <img src="profile.jpg" alt="Profile photo" class="profile-img">

        <h1 class="mt-2">TAMANNA JARIN TIMA</h1>
        <h2 class="h6 text-primary">SOFTWARE ENGINEER</h2>

        <?php if ($status): ?>
          <?php if ($status === 'success'): ?>
            <div class="alert alert-success mt-3">Message sent successfully.</div>
          <?php else: ?>
            <div class="alert alert-danger mt-3">Error: <?= htmlspecialchars($msg) ?></div>
          <?php endif; ?>
        <?php endif; ?>

        <!-- Contact Info -->
        <ul class="list-unstyled text-start mt-4 info-list">
          <li>👤 Female</li>
          <li>🎂 July 27, 2003</li>
          <li>📞 <span id="phoneText">123-456-789</span></li>
          <li>
            📧 <a href="mailto:tamanna.tima27@gmail.com" id="emailText">tamanna.tima27@gmail.com</a>
            <button class="btn btn-sm btn-outline-primary ms-2" id="copyEmailBtn">Copy</button>
          </li>
          <li>📍 Dhaka, Bangladesh</li>
          <li>🌐 <a href="#" onclick="return false;">www.tamannajarin.dev</a></li>
          <li>🔗 <a href="#" onclick="return false;">linkedin.com/in/tamannajarin</a></li>
          <li>🐙 <a href="#" onclick="return false;">github.com/tamannajarin</a></li>
        </ul>

        <div class="text-start mt-4 d-grid gap-2">
          <button type="button" class="btn btn-info text-white" id="showContact">Show Contact Info</button>
          <a class="btn btn-outline-primary" href="view_messages.php">Admin: View Messages</a>
          <button class="btn btn-primary" id="printBtn">Print CV</button>
        </div>
      </aside>

      <!-- Main content -->
      <main class="col-md-8 main-content">

        <!-- About -->
        <div class="section">
          <h3>ABOUT ME</h3>
          <p>
            Software Engineer with a strong foundation in Data Science and full-stack basics (PHP, MySQL, HTML, CSS, JavaScript).
            Passionate about building clean, simple, and user-friendly solutions. Known for fast learning,
            clear documentation, and a tidy code style. Looking to contribute to real projects and grow with a collaborative team.
          </p>
        </div>

        <!-- Skills -->
        <div class="section">
          <h3>SKILLS</h3>
          <div class="mb-2"><strong>Programming</strong></div>
          <div>
            <span class="pill">C</span>
            <span class="pill">Java</span>
            <span class="pill">PHP</span>
            <span class="pill">HTML</span>
            <span class="pill">CSS</span>
            <span class="pill">JavaScript (DOM)</span>
          </div>

          <div class="mt-3 mb-2"><strong>Frameworks & Tools</strong></div>
          <div>
            <span class="pill">Bootstrap</span>
            <span class="pill">Node.js (Basics)</span>
            <span class="pill">React (Basics)</span>
            <span class="pill">Git</span>
            <span class="pill">VS Code</span>
            <span class="pill">XAMPP</span>
          </div>

          <div class="mt-3 mb-2"><strong>Databases</strong></div>
          <div>
            <span class="pill">MySQL</span>
            <span class="pill">phpMyAdmin</span>
          </div>

          <div class="mt-3 mb-2"><strong>Soft Skills</strong></div>
          <div>
            <span class="pill">Communication</span>
            <span class="pill">Teamwork</span>
            <span class="pill">Documentation</span>
            <span class="pill">Problem Solving</span>
            <span class="pill">Time Management</span>
          </div>
        </div>

        <!-- Education -->
        <div class="section">
          <h3>EDUCATION</h3>
          <ul class="list-unstyled">
            <li>
              <strong>Daffodil International University</strong><br>
              B.Sc. in Data Science — GPA: <strong>4.00</strong><br>
              <span>Jan 2023 – Dec 2026</span>
            </li>
          </ul>
        </div>

        <!-- Experience -->
        <div class="section">
          <h3>EXPERIENCE</h3>
          <ul class="list-unstyled">
            <li class="mb-3">
              <strong>Volunteer — DIU Tech Fest</strong> <small class="text-muted">2024</small><br>
              Assisted with technical setups and session logistics. Collaborated with cross-functional teams to keep events running smoothly.
            </li>
            <li class="mb-3">
              <strong>Member — TEDxDIU</strong> <small class="text-muted">2024 – Present</small><br>
              Contributed to content planning, speaker coordination, and community engagement activities.
            </li>
          </ul>
        </div>

        <!-- Certifications -->
        <div class="section">
          <h3>CERTIFICATIONS</h3>
          <ul>
            <li>Web Development Fundamentals — Coursera/Local Bootcamp</li>
            <li>Data Science Basics — Introductory Certificate</li>
          </ul>
        </div>

        <!-- Achievements -->
        <div class="section">
          <h3>ACHIEVEMENTS</h3>
          <ul>
            <li>Led team mini-project to build a PHP CRUD contact management module demonstrated in class.</li>
          </ul>
        </div>

        <!-- Projects -->
        <div class="section">
          <h3>PROJECTS</h3>
          <ul class="list-unstyled">
            <li class="project-item">
              <strong>Portfolio Contact Management (PHP CRUD)</strong><br>
              <small>PHP • MySQL • Bootstrap • Admin panel for messages</small>
            </li>
            <li class="project-item">
              <strong>ATM Simulation Platform</strong><br>
              <small>Java • OOP • Console</small>
            </li>
            <li class="project-item">
              <strong>Airline Reservation Console App</strong><br>
              <small>C • Data Structures • File I/O</small>
            </li>
            <li class="project-item">
              <strong>Hospital Management Portal</strong><br>
              <small>Java • Collections • MVC (basic)</small>
            </li>
            <li class="project-item">
              <strong>Autonomous Obstacle-Avoiding Rover</strong><br>
              <small>Robotics • Sensors</small>
            </li>
          </ul>
        </div>

        <!-- Strengths & Languages -->
        <div class="section">
          <h3>STRENGTHS</h3>
          <div>
            <span class="pill">Clean Code</span>
            <span class="pill">Consistency</span>
            <span class="pill">Fast Learner</span>
            <span class="pill">Attention to Detail</span>
          </div>

          <div class="mt-3"><h3>LANGUAGES & INTERESTS</h3></div>
          <ul class="mb-0">
            <li><strong>Languages:</strong> Bangla (Native), English (Fluent)</li>
            <li><strong>Interests:</strong> Reading books, Music, Competitive programming (beginner), Problem solving</li>
          </ul>
        </div>

        <!-- Contact form -->
        <button class="btn btn-primary" id="contactBtn">Contact Me</button>
        <div class="contact-form-container" id="contactForm">
          <form action="contact.php" method="POST" novalidate>
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control" name="name" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="text" class="form-control" name="phone" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Subject</label>
              <input type="text" class="form-control" name="subject" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Message</label>
              <textarea class="form-control" name="message" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <button type="button" class="btn btn-outline-secondary ms-2" id="closeFormBtn">Cancel</button>
          </form>
        </div>

        <!-- Footer -->
        <footer class="text-center pt-3 border-top mt-4">
          <p class="m-0">&copy; <span id="year"></span> Tamanna Jarin Tima</p>
        </footer>
      </main>
    </div>
  </div>

  <!-- Back to top -->
  <button id="toTop" class="btn btn-primary rounded-circle p-3" aria-label="Scroll to top">↑</button>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // CONTACT FORM (robust: open + smooth scroll)
    const contactBtn   = document.getElementById('contactBtn');
    const showContact  = document.getElementById('showContact');
    const contactForm  = document.getElementById('contactForm');
    const closeFormBtn = document.getElementById('closeFormBtn');

    function openForm(e) {
      if (e) e.preventDefault();
      if (!contactForm) return;
      contactForm.style.display = 'block';
      contactForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    if (contactBtn)  contactBtn.addEventListener('click', openForm);
    if (showContact) showContact.addEventListener('click', openForm);
    if (closeFormBtn) closeFormBtn.addEventListener('click', () => {
      if (contactForm) contactForm.style.display = 'none';
    });

    // THEME TOGGLE
    const themeBtn=document.getElementById('themeBtn');
    const savedTheme=localStorage.getItem('cvTheme');
    if(savedTheme==='dark'){document.body.classList.add('dark');themeBtn.textContent='☀️ Light';}
    themeBtn.onclick=function(){
      document.body.classList.toggle('dark');
      const isDark=document.body.classList.contains('dark');
      localStorage.setItem('cvTheme',isDark?'dark':'light');
      this.textContent=isDark?'☀️ Light':'🌙 Dark';
    };

    // SCROLL TO TOP
    const toTop=document.getElementById('toTop');
    window.addEventListener('scroll',()=>{toTop.style.display=window.scrollY>200?'block':'none';});
    toTop.onclick=()=>window.scrollTo({top:0,behavior:'smooth'});

    // COPY EMAIL
    const copyEmailBtn=document.getElementById('copyEmailBtn');
    if(copyEmailBtn){copyEmailBtn.onclick=()=>{const text=document.getElementById('emailText').textContent;
      navigator.clipboard.writeText(text);
      copyEmailBtn.textContent='Copied!';
      setTimeout(()=>copyEmailBtn.textContent='Copy',1200);};}

    // PRINT CV
    const printBtn=document.getElementById('printBtn');
    if(printBtn){printBtn.onclick=()=>window.print();}

    // YEAR
    document.getElementById('year').textContent=new Date().getFullYear();
  </script>
</body>
</html>


