<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>MindForge - Login</title>
    
    <!-- Fonts and Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Custom CSS -->
    <link href="login.css" rel="stylesheet" />
</head>
<body>
    <!-- Decorative abstract elements -->
    <div class="blob blob-primary"></div>
    <div class="blob blob-secondary"></div>
    
    <main class="main-container">
        <!-- Gamification Widget (Desktop Left Sidebar) -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="logo-group mb-lg">
                    <div class="logo-icon-dark">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">school</span>
                    </div>
                    <span class="text-headline-md font-extrabold text-ink-dark">MindForge</span>
                </div>
                <h1 class="text-display text-ink-dark leading-tight">Master your<br/>academic journey.</h1>
            </div>
            
            <div class="status-card level-2-elevation">
                <div class="status-card-bg"></div>
                <div class="status-card-content">
                    <div class="status-header">
                        <span class="text-label-sm text-muted uppercase tracking-wider">Current Status</span>
                        <span class="material-symbols-outlined text-xp-violet" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                    </div>
                    
                    <div class="status-user">
                        <div class="level-badge border-white-2 shadow-sm">
                            <span class="text-headline-md text-secondary">12</span>
                        </div>
                        <div>
                            <h3 class="text-headline-md text-ink-dark">Level 12 Scholar</h3>
                            <p class="text-body-md text-muted flex-center gap-sm mt-xs">
                                <span class="material-symbols-outlined text-green-500 icon-sm">trending_up</span>
                                <span class="text-green-600 font-medium">+50 XP</span> earned today
                            </p>
                        </div>
                    </div>
                    
                    <div class="progress-bar-container">
                        <div class="progress-bar-fill">
                            <div class="progress-bar-shimmer"></div>
                        </div>
                    </div>
                    <p class="text-label-sm text-right text-muted mt-sm">2,450 / 3,000 XP to next level</p>
                </div>
            </div>
        </div>

        <!-- Login Card -->
        <div class="form-wrapper">
            <div class="login-card level-2-elevation">
                <!-- Mobile Header -->
                <div class="mobile-header">
                    <div class="logo-icon-dark logo-icon-sm">
                        <span class="material-symbols-outlined text-white icon-sm" style="font-variation-settings: 'FILL' 1;">school</span>
                    </div>
                    <span class="text-headline-md font-extrabold text-ink-dark">MindForge</span>
                </div>
                
                <div class="login-header">
                    <h2 class="text-headline-lg text-ink-dark mb-xs">Welcome back</h2>
                    <p class="text-body-md text-muted">Log in to your academic portal.</p>
                </div>
                
                <form class="login-form" action="lgn.php" method="POST" >
                    <div class="form-group">
                        <label class="text-label-md text-ink-dark" for="email">Username</label>
                        <div class="input-wrapper">
                            <input class="form-input text-body-md text-ink-dark" id="username" placeholder="Enter Username" type="username" name="username" required />
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="text-label-md text-ink-dark" for="password">Password</label>
                        <div class="input-wrapper">
                            <input class="form-input text-body-md text-ink-dark" id="password" placeholder="••••••••" type="password" name="password" required />
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <div class="flex-center">
                            <input class="checkbox" id="remember-me" type="checkbox"/>
                            <label class="text-body-md text-muted checkbox-label" for="remember-me">
                                Remember Me
                            </label>
                        </div>
                        <a class="text-label-md text-secondary hover-secondary" href="#">
                            Forgot Password?
                        </a>
                    </div>
                    
                    <button class="btn-primary text-label-md" type="submit" name="login" >
                        Login
                    </button>
                </form>
                
                <div class="signup-prompt">
                    <p class="text-body-md text-muted">
                        Don't have an account? 
                        <a class="text-label-md text-secondary hover-secondary font-semibold" href="registration.php">Create one</a>
                    </p>
                </div>
            </div>

            <!-- Mobile Gamification preview -->
            <div class="mobile-gamification level-2-elevation">
                <div class="flex-center gap-md">
                    <div class="mobile-level-badge">
                        <span class="text-label-md text-secondary">Lvl 12</span>
                    </div>
                    <div>
                        <h3 class="text-label-md text-ink-dark">Scholar Status</h3>
                        <p class="text-label-sm text-green-600">+50 XP today</p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-outline">chevron_right</span>
            </div>
        </div>
    </main>
</body>
</html>