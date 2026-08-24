<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Registration - MindForge</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="registration.css">
</head>
<body>
    <main class="main-layout">
        <!-- Left Side: Branding & Illustration -->
        <div class="left-panel">
            <!-- Subtle decorative elements -->
            <div class="decor-circle decor-top-right"></div>
            <div class="decor-circle decor-bottom-left"></div>
            
            <div class="left-content-wrapper">
                <div>
                    <h1 class="brand-title">MindForge</h1>
                    <p class="brand-subtitle">Your knowledge has value.</p>
                </div>
                
                <div class="illustration-container">
                    <img alt="Students learning together" class="illustration-img" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDTOqglX9sbBzVm8YcmDziqqihKtw1XP4SGz19MoFKFOPjXSbQRq7UOVaMYdSmiUZ5BB30HJnc83xQB3UZhxIDl54b1dWWzdiaPt8FPybyOE45BukIHIQy9Zrhploewny79tIlRrBv3tEx_FL0nsFCcXHIRWYA5VWn07uXGLWDckxj_HzY_-PTp5qJYrmiH_nDEyhCns-yzaRi71JQ8PvaRSQBwT64kvTS9dfIQsmDXQxqsEnd3HoUi"/>
                </div>
                
                <div class="brand-description">
                    Join the premier platform for academic exchange. Connect, share, and elevate your learning experience.
                </div>
            </div>
        </div>

        <!-- Right Side: Registration Form -->
		<div class="right-panel">
            <!-- Mobile Brand Header -->
            <div class="mobile-header">
                <h1 class="mobile-title">MindForge</h1>
                <p class="mobile-subtitle">Your knowledge has value.</p>
            </div>
            
            <div class="form-card">
                <div class="form-header">
                    <h2 class="form-title">Create Account</h2>
                    <p class="form-subtitle">Enter your details to begin your journey.</p>
                </div>
                
                <form class="registration-form" action="reg.php" method="post" >
                    <!-- Full Name -->
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input id="username" placeholder="Enter Username" type="text" name="username" class="form-input" required />
                    </div>
                    
                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input id="email" placeholder="Example@gmail.com" type="email" name="email" class="form-input" required />
                    </div>
                    
                    <!-- Password Group -->
                    <div class="form-group form-grid">
                        <div>
                            <label for="password">Set Password</label>
                            <input id="password" placeholder="••••••••" type="password" name="password" class="form-input" required />
                        </div>
                        <div>
                            <label for="role">Role</label>
                            <select id="role" name="role" class="form-input" required >
                                <option disabled selected value="">Select Role</option>
                                <option value="admin">Admin</option>
                                <option value="student">Student</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Academic Details -->
                    <div class="form-group form-grid">
                        <div>
                            <label for="semester">Semester</label>
							<input id="semester" placeholder="e.g. 5" type="text" name="semester" class="form-input" required />
                        </div>
                        <div>
                            <label for="department">Department</label>
                            <input id="department" placeholder="e.g. Computer Science" type="text" name="department" class="form-input" required />
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="registration" class="btn-submit">
                            Create Account
                            <span class="material-symbols-outlined btn-icon">arrow_forward</span>
                        </button>
                    </div>
                    
                    <div class="form-footer">
                        <a href="login.php" class="login-link">Already have an account? Login</a>
                    </div>
                </form>
            </div>
        </div>
	</main>
</body>
</html>