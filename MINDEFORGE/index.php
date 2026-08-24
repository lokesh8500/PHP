<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>MindForge - Learn. Contribute. Rise.</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="index.css"/>
</head>
<body>
    <!-- TopNavBar -->
    <nav class="navbar">
        <div class="nav-container max-width-container">
            <div class="nav-left">
                <a class="logo" href="#">MindForge</a>
                <div class="nav-links">
                    <a href="#">Courses</a>
                    <a href="#">Institutions</a>
                    <a href="#">About</a>
                </div>
            </div>
            <div class="nav-actions">
                <a href="login.php"><button class="btn btn-text">Login</button></a>
                <button class="btn btn-primary">Get Started</button>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section class="hero max-width-container">
            <div class="hero-content">
                <h1 class="hero-title">Learn. Contribute. <span class="highlight-text">Rise.</span></h1>
                <p class="hero-description">
                    The definitive knowledge-sharing platform where students collaborate, share notes, answer questions, and build their academic reputation through a gamified XP system.
                </p>
                <div class="hero-buttons">
                    <button class="btn btn-primary btn-large hover-lift">Get Started</button>
                    <button class="btn btn-outline btn-large hover-lift">Explore Knowledge</button>
                </div>
            </div>
            
            <div class="hero-visual">
                <div class="dashboard-preview">
                    <img alt="Dashboard Preview" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDOdVYeYtldmMbmX0VFOqcVYnafKdvGZPWfBaNbA-aUaozmm8QGtsZ2wgXd65JPHD9ma9Flu9D14MQa4GfuYVYctTILwtxpgNrLBqg9G6SLa9qAep9c4nb6HYG0RnSHDVrC-D6H7C_rx3aVZawmeEkZ1lfw9VsiAytspiVy0Nl98RJgwSuhKXUE-ekNsIU_6T5mTBacDE6mIcvFh2aY3-gsT4DM2LIB0r6jfy7CWIg9_NuJ6OJjn4d7"/>
                    
                    <!-- Decorative elements floating around dashboard -->
                    <div class="floating-badge bounce-animation">
                        <span class="material-symbols-outlined badge-icon" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                        <div class="badge-text">
                            <p class="badge-subtitle">Rank up</p>
                            <p class="badge-title">+500 XP Earned</p>
                        </div>
                    </div>
                </div>
                <!-- Abstract background blob -->
                <div class="hero-blob"></div>
            </div>
        </section>

        <!-- Features Bento Grid -->
        <section class="features-section">
            <div class="max-width-container">
                <div class="section-header">
                    <h2>Elevate Your Academic Journey</h2>
                    <p>Master your subjects, help peers, and gain recognition within a vibrant academic community.</p>
                </div>
                
                <div class="bento-grid">
                    <!-- Share Knowledge (Large Span) -->
                    <div class="bento-card col-span-2 overflow-hidden group">
                        <div class="card-content-relative">
                            <div class="icon-wrapper icon-primary">
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">description</span>
                            </div>
                            <h3>Share Knowledge</h3>
                            <p>Upload and discover high-quality study notes, lecture summaries, and comprehensive guides curated by top students.</p>
                        </div>
                        <div class="decorative-circle"></div>
                    </div>
                    
                    <!-- Earn XP (Small Span) -->
                    <div class="bento-card border-top-accent flex-col-between">
                        <div>
                            <div class="icon-wrapper icon-secondary">
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">trending_up</span>
                            </div>
                            <h3>Earn XP</h3>
                            <p>Get rewarded for every valuable contribution. Turn your study sessions into progress.</p>
                        </div>
                        <div class="xp-bar-container">
                            <div class="xp-bar-header">
                                <span>Level 12 Scholar</span>
                                <span class="xp-percent">85%</span>
                            </div>
                            <div class="xp-track">
                                <div class="xp-fill"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Ask Questions (Small Span) -->
                    <div class="bento-card">
                        <div class="icon-wrapper icon-neutral">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">forum</span>
                        </div>
                        <h3>Ask Questions</h3>
                        <p>Stuck on a tough concept? Tap into a community-driven Q&amp;A space for immediate academic support.</p>
                    </div>
                    
                    <!-- Climb Leaderboard (Large Span) -->
                    <div class="bento-card col-span-2 flex-row-responsive items-center gap-large">
                        <div class="flex-1">
                            <div class="icon-wrapper icon-tertiary">
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">emoji_events</span>
                            </div>
                            <h3>Climb the Leaderboard</h3>
                            <p>Showcase your academic prowess. Compete in weekly rankings and establish your reputation as a subject matter expert.</p>
                        </div>
                        
                        <div class="leaderboard-mockup">
                            <div class="leaderboard-item active-item">
                                <span class="rank-number">1</span>
                                <div class="avatar">JD</div>
                                <div class="user-info">
                                    <p class="user-name">Jane Doe</p>
                                    <p class="user-xp">12,450 XP</p>
                                </div>
                            </div>
                            <div class="leaderboard-item">
                                <span class="rank-number inactive-rank">2</span>
                                <div class="avatar">AS</div>
                                <div class="user-info">
                                    <p class="user-name inactive-name">Alex Smith</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container max-width-container">
            <div class="footer-logo">MindForge</div>
            <div class="footer-links">
                <a href="#">Institutional Access</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Support</a>
            </div>
            <div class="footer-copyright">
                © 2024 MindForge. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>