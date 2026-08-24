<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MindForge - Student Profile</title>
  <link rel="stylesheet" href="dashboard.css" />
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>
<body>

  <div class="app-container">
    
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
      <div class="brand">
        <i class="fa-solid fa-brain brand-icon"></i>
        <h2>MindForge</h2>
      </div>

      <nav class="nav-menu">
        <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="shownote.php" class="nav-item"><i class="fa-solid fa-book-open"></i> Knowledge Hub</a>
        <a href="questions.php" class="nav-item"><i class="fa-solid fa-circle-question"></i> Questions</a>
        <a href="shareknowledge.php" class="nav-item"><i class="fa-solid fa-share-nodes"></i> Share Knowledge</a>
        <a href="leaderboard.php" class="nav-item"><i class="fa-solid fa-trophy"></i> Leaderboard</a>
        <a href="profile.php" class="nav-item active"><i class="fa-solid fa-user"></i> My Profile</a>
        <a href="notification.php" class="nav-item"><i class="fa-solid fa-bell"></i> Notifications</a>
      </nav>

      <div class="sidebar-footer">
        <a href="#" class="nav-item logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-content">
      
      <!-- Top Header -->
      <header class="top-header">
        <div class="search-bar">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" placeholder="Search profile activity, resources..." />
        </div>
        <div class="header-right">
          <button class="icon-btn"><i class="fa-solid fa-bell"></i><span class="badge-dot"></span></button>
          <div class="user-profile">
            <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Lokesh Avatar" />
            <div class="user-info">
              <span class="user-name">Lokesh V.</span>
              <span class="user-role">Student</span>
            </div>
          </div>
        </div>
      </header>

      <!-- Profile Body -->
      <div class="dashboard-body">
        
        <!-- Profile Hero Header -->
        <div class="card profile-hero-card">
          <div class="profile-hero-top">
            <div class="profile-avatar-large">
              <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Lokesh Avatar" />
              <button class="avatar-edit-btn" title="Edit Avatar"><i class="fa-solid fa-camera"></i></button>
            </div>
            
            <div class="profile-main-details">
              <div class="profile-name-row">
                <h1>Lokesh V.</h1>
                <span class="rank-badge silver-rank"><i class="fa-solid fa-award"></i> Rank #2 Overall</span>
              </div>
              <p class="profile-meta">
                <span><i class="fa-solid fa-graduation-cap"></i> Semester 4</span>
                <span class="dot-separator">•</span>
                <span><i class="fa-solid fa-building-columns"></i> Dept. of Computer Applications (BCA)</span>
                <span class="dot-separator">•</span>
                <span><i class="fa-solid fa-location-dot"></i> Main Campus</span>
              </p>
              
              <!-- Rank Progress Bar -->
              <div class="xp-progress-container">
                <div class="xp-progress-header">
                  <span class="xp-label"><i class="fa-solid fa-bolt"></i> <strong>1,180 XP</strong> Earned</span>
                  <span class="xp-next">Next Rank: <strong>Scholar Tier I</strong> (1,500 XP)</span>
                </div>
                <div class="xp-track">
                  <div class="xp-fill" style="width: 78.6%;"></div>
                </div>
                <span class="xp-remaining">320 XP needed to level up</span>
              </div>
            </div>

            <div class="profile-actions">
              <button class="btn btn-secondary"><i class="fa-solid fa-pen"></i> Edit Profile</button>
              <button class="btn btn-primary"><i class="fa-solid fa-share-nodes"></i> Share Profile</button>
            </div>
          </div>
        </div>

        <!-- Metric Callouts Row -->
        <div class="metrics-grid">
          <div class="card metric-card">
            <div class="metric-icon blue-bg"><i class="fa-solid fa-book-bookmark"></i></div>
            <div class="metric-info">
              <span class="metric-value">18</span>
              <span class="metric-label">Notes Shared</span>
            </div>
          </div>

          <div class="card metric-card">
            <div class="metric-icon purple-bg"><i class="fa-solid fa-comments"></i></div>
            <div class="metric-info">
              <span class="metric-value">32</span>
              <span class="metric-label">Answers Given</span>
            </div>
          </div>

          <div class="card metric-card">
            <div class="metric-icon green-bg"><i class="fa-solid fa-circle-check"></i></div>
            <div class="metric-info">
              <span class="metric-value">14</span>
              <span class="metric-label">Best Answers</span>
            </div>
          </div>

          <div class="card metric-card">
            <div class="metric-icon gold-bg"><i class="fa-solid fa-thumbs-up"></i></div>
            <div class="metric-info">
              <span class="metric-value">245</span>
              <span class="metric-label">Helpful Votes</span>
            </div>
          </div>
        </div>

        <!-- Badges & Achievements Highlight -->
        <div class="card badge-section-card">
          <div class="card-header">
            <h2><i class="fa-solid fa-certificate"></i> Earned Badges</h2>
            <a href="#" class="view-all-link">View All (8)</a>
          </div>
          <div class="badges-row">
            <div class="badge-item">
              <div class="badge-icon-circle purple-bg"><i class="fa-solid fa-fire"></i></div>
              <span class="badge-title">On Fire</span>
              <span class="badge-desc">7 Day Streak</span>
            </div>
            <div class="badge-item">
              <div class="badge-icon-circle blue-bg"><i class="fa-solid fa-bolt"></i></div>
              <span class="badge-title">Speedy</span>
              <span class="badge-desc">Fast Answer</span>
            </div>
            <div class="badge-item">
              <div class="badge-icon-circle green-bg"><i class="fa-solid fa-database"></i></div>
              <span class="badge-title">DBMS Specialist</span>
              <span class="badge-desc">10+ SQL Answers</span>
            </div>
            <div class="badge-item">
              <div class="badge-icon-circle gold-bg"><i class="fa-solid fa-star"></i></div>
              <span class="badge-title">Top Rated</span>
              <span class="badge-desc">95%+ Acceptance</span>
            </div>
            <div class="badge-item badge-locked">
              <div class="badge-icon-circle gray-bg"><i class="fa-solid fa-lock"></i></div>
              <span class="badge-title">Knowledge Architect</span>
              <span class="badge-desc">50 Notes Shared</span>
            </div>
          </div>
        </div>

        <!-- Tabs Section & Recent Contributions -->
        <div class="profile-tabs-wrapper">
          <div class="card filter-card">
            <div class="filter-pills">
              <button class="pill-btn active"><i class="fa-solid fa-layer-group"></i> Contributions</button>
              <button class="pill-btn"><i class="fa-solid fa-award"></i> Achievements</button>
              <button class="pill-btn"><i class="fa-solid fa-clock-rotate-left"></i> Recent Activity</button>
            </div>
          </div>

          <!-- Cards Grid: Displaying recent items -->
          <div class="cards-grid">
            
            <!-- Note Contribution -->
            <div class="card resource-card">
              <div class="card-header-sm">
                <span class="category-tag blue-tag"><i class="fa-solid fa-book"></i> Notes</span>
                <span class="timestamp">2 days ago</span>
              </div>
              <h3>Relational Algebra & Normalization Rules</h3>
              <p class="resource-snippet">Detailed guide covering 1NF, 2NF, 3NF, BCNF with step-by-step SQL conversion examples and practical join diagrams.</p>
              <div class="card-footer-sm">
                <div class="stats-group">
                  <span><i class="fa-solid fa-thumbs-up"></i> 42</span>
                  <span><i class="fa-solid fa-download"></i> 128</span>
                </div>
                <span class="subject-chip">DBMS</span>
              </div>
            </div>

            <!-- Question Answered -->
            <div class="card resource-card">
              <div class="card-header-sm">
                <span class="category-tag green-tag"><i class="fa-solid fa-circle-check"></i> Accepted Answer</span>
                <span class="timestamp">4 days ago</span>
              </div>
              <h3>How to configure ADO.NET SqlConnection string for SQL Server Authentication?</h3>
              <p class="resource-snippet">Answered with code snippet showing full ConnectionString initialization, try-catch error handling, and parameterization.</p>
              <div class="card-footer-sm">
                <div class="stats-group">
                  <span><i class="fa-solid fa-thumbs-up"></i> 19</span>
                  <span><i class="fa-solid fa-comment"></i> 4</span>
                </div>
                <span class="subject-chip">VB.NET</span>
              </div>
            </div>

            <!-- Note Contribution -->
            <div class="card resource-card">
              <div class="card-header-sm">
                <span class="category-tag blue-tag"><i class="fa-solid fa-book"></i> Notes</span>
                <span class="timestamp">1 week ago</span>
              </div>
              <h3>jQuery Event Handling & DOM Manipulation Cheatsheet</h3>
              <p class="resource-snippet">Quick reference for common selectors, AJAX fetch calls, event bindings, and dynamic element creation tricks.</p>
              <div class="card-footer-sm">
                <div class="stats-group">
                  <span><i class="fa-solid fa-thumbs-up"></i> 35</span>
                  <span><i class="fa-solid fa-download"></i> 89</span>
                </div>
                <span class="subject-chip">Web Tech</span>
              </div>
            </div>

          </div>
        </div>

      </div>
    </main>

  </div>

</body>
</html>