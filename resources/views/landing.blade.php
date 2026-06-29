<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FraudGuard - Banking Fraud Expert System</title>
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  <style>
    /* Landing-specific enhancements */
    .landing-wrap {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .landing-header {
      padding: 24px var(--container-margin);
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      width: 100%;
      margin: 0 auto;
    }

    .landing-logo {
      font-family: 'Poppins', sans-serif;
      font-size: 22px;
      font-weight: 700;
      color: var(--secondary);
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }

    .landing-logo .material-symbols-outlined {
      font-size: 26px;
      color: var(--primary);
      margin-bottom: 0;
    }

    .hero-section {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 80px var(--container-margin) 64px;
      position: relative;
      overflow: hidden;
    }

    /* Radial glow behind hero text */
    .hero-section::before {
      content: '';
      position: absolute;
      top: 20%;
      left: 50%;
      transform: translateX(-50%);
      width: 800px;
      height: 400px;
      background: radial-gradient(ellipse at center, rgba(160, 120, 255, 0.12) 0%, transparent 70%);
      pointer-events: none;
      z-index: 0;
    }

    .hero-section > * { position: relative; z-index: 1; }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 28px;
      background: rgba(255, 255, 255, 0.04);
      padding: 8px 18px;
      border-radius: var(--border-radius-full);
      border: 1px solid rgba(255, 255, 255, 0.08);
      font-size: 13px;
      font-weight: 500;
      color: var(--secondary-fixed);
    }

    .hero-title {
      font-family: 'Poppins', sans-serif;
      font-size: clamp(40px, 6vw, 72px);
      font-weight: 700;
      line-height: 1.1;
      margin: 0 0 24px;
      max-width: 860px;
    }

    .hero-title .highlight {
      color: var(--primary);
    }

    .hero-subtitle {
      font-size: 18px;
      color: rgba(255, 255, 255, 0.65);
      max-width: 580px;
      margin: 0 0 40px;
      line-height: 1.7;
    }

    .hero-cta {
      display: flex;
      gap: 16px;
      align-items: center;
      flex-wrap: wrap;
      justify-content: center;
    }

    .btn-secondary-outline {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 24px;
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: var(--border-radius-default);
      color: rgba(255, 255, 255, 0.75);
      text-decoration: none;
      font-size: 15px;
      font-weight: 500;
      transition: all 0.2s ease;
    }

    .btn-secondary-outline:hover {
      border-color: rgba(255, 255, 255, 0.35);
      color: var(--secondary);
    }

    /* Stats strip */
    .stats-strip {
      display: flex;
      justify-content: center;
      gap: 64px;
      padding: 40px var(--container-margin);
      border-top: 1px solid rgba(255, 255, 255, 0.05);
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      max-width: 1200px;
      width: 100%;
      margin: 0 auto;
    }

    .stat-item {
      text-align: center;
    }

    .stat-value {
      font-family: 'Poppins', sans-serif;
      font-size: 32px;
      font-weight: 700;
      color: var(--primary);
      display: block;
    }

    .stat-label {
      font-size: 13px;
      color: rgba(255, 255, 255, 0.5);
      margin-top: 4px;
      display: block;
    }

    /* Features section */
    .features-section {
      padding: 80px var(--container-margin);
      max-width: 1200px;
      width: 100%;
      margin: 0 auto;
    }

    .section-label {
      text-align: center;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 2px;
      color: var(--secondary-fixed);
      margin-bottom: 16px;
      text-shadow: 0 0 20px rgba(169, 249, 0, 0.3);
    }

    .section-title {
      text-align: center;
      font-family: 'Poppins', sans-serif;
      font-size: clamp(24px, 3vw, 36px);
      font-weight: 700;
      margin: 0 0 48px;
      color: var(--secondary);
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: var(--grid-gutter);
    }

    /* Override glass-card icon style for feature cards */
    .feature-card .material-symbols-outlined {
      font-size: 32px !important;
      margin-bottom: 16px !important;
      padding: 12px;
      background: rgba(255, 255, 255, 0.04);
      border-radius: var(--border-radius-lg);
      border: 1px solid rgba(255, 255, 255, 0.06);
      display: inline-flex;
    }

    .feature-card:nth-child(1) .material-symbols-outlined { color: var(--primary); }
    .feature-card:nth-child(2) .material-symbols-outlined { color: var(--secondary-fixed); }
    .feature-card:nth-child(3) .material-symbols-outlined { color: var(--tertiary); }

    .feature-title {
      font-size: 18px;
      font-weight: 600;
      margin: 0 0 10px;
      color: var(--secondary);
    }

    .feature-desc {
      font-size: 14px;
      color: rgba(255, 255, 255, 0.6);
      line-height: 1.7;
      margin: 0;
    }

    /* Landing footer */
    .landing-footer {
      text-align: center;
      padding: 32px var(--container-margin);
      color: rgba(255, 255, 255, 0.3);
      font-size: 13px;
      border-top: 1px solid rgba(255, 255, 255, 0.04);
    }
  </style>
</head>
<body>

  <div class="landing-wrap">

    <div class="landing-header">
      <a href="#" class="landing-logo">
        <span class="material-symbols-outlined">shield_locked</span>
        FraudGuard
      </a>
      <a href="{{ route('login') }}" class="primary-button primary-button-glow" style="padding:10px 24px;font-size:14px;">
        Sign In
        <span class="material-symbols-outlined" style="font-size:18px;margin-bottom:0;">login</span>
      </a>
    </div>

    <section class="hero-section">
      <div class="hero-badge">
        <div class="status-pip-pulse"></div>
        Expert System Active
      </div>

      <h1 class="hero-title">
        Advanced <span class="highlight">Fraud Detection</span><br>with Expert Precision
      </h1>

      <p class="hero-subtitle">
        Utilizing Backward Chaining inference to detect, classify, and manage
        fraudulent banking transactions in real-time — with full transparency.
      </p>

      <div class="hero-cta">
        <a href="{{ route('login') }}" class="primary-button primary-button-glow">
          Login to Portal
          <span class="material-symbols-outlined" style="font-size:18px;margin-bottom:0;">arrow_forward</span>
        </a>
        <a href="#features" class="btn-secondary-outline">
          <span class="material-symbols-outlined" style="font-size:18px;margin-bottom:0;">info</span>
          Learn More
        </a>
      </div>
    </section>

    <div class="stats-strip">
      <div class="stat-item">
        <span class="stat-value">3</span>
        <span class="stat-label">User Roles</span>
      </div>
      <div class="stat-item">
        <span class="stat-value">7+</span>
        <span class="stat-label">Pre-built Rules</span>
      </div>
      <div class="stat-item">
        <span class="stat-value neon-text-glow" style="color:var(--secondary-fixed);">100%</span>
        <span class="stat-label">Explainable AI</span>
      </div>
      <div class="stat-item">
        <span class="stat-value">PDF/Excel</span>
        <span class="stat-label">Export Formats</span>
      </div>
    </div>

    <section class="features-section" id="features">
      <p class="section-label">What We Offer</p>
      <h2 class="section-title">Intelligent Fraud Detection,<br>Fully Transparent</h2>

      <div class="features-grid">
        <div class="glass-card feature-card">
          <span class="material-symbols-outlined">psychology</span>
          <h3 class="feature-title">Backward Chaining Engine</h3>
          <p class="feature-desc">
            Tests high-risk hypotheses first — Fraud, then Suspicious, then Normal — and works
            backward through expert-defined rules to find supporting facts. Efficient and targeted.
          </p>
        </div>
        <div class="glass-card feature-card">
          <span class="material-symbols-outlined">account_tree</span>
          <h3 class="feature-title">Transparent Trace Logs</h3>
          <p class="feature-desc">
            Every decision is fully explainable. View the exact rules evaluated, conditions
            tested, actual vs. expected values, and the exact reasoning path taken — no black box.
          </p>
        </div>
        <div class="glass-card feature-card">
          <span class="material-symbols-outlined">database</span>
          <h3 class="feature-title">Dynamic Knowledge Base</h3>
          <p class="feature-desc">
            Experts can add, edit, activate, deactivate, and test inference rules in real-time
            to adapt the detection engine to emerging fraud patterns instantly.
          </p>
        </div>
      </div>
    </section>

    <footer class="landing-footer">
      &copy; {{ date('Y') }} FraudGuard Expert System &mdash; Banking Fraud Detection Platform
    </footer>

  </div>

</body>
</html>
