<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MindForge - Student Dashboard</title>
  <link rel="stylesheet" href="style.css" />
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link href="dashboard.css" rel="stylesheet" />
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
        <a href="dashboard.php" class="nav-item active"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="shownote.php" class="nav-item"><i class="fa-solid fa-book-open"></i> Knowledge Hub</a>
        <a href="questions.php" class="nav-item"><i class="fa-solid fa-circle-question"></i> Questions</a>
        <a href="shareknowledge.php" class="nav-item"><i class="fa-solid fa-share-nodes"></i> Share Knowledge</a>
        <a href="leaderboard.php" class="nav-item"><i class="fa-solid fa-trophy"></i> Leaderboard</a>
        <a href="profile.php" class="nav-item"><i class="fa-solid fa-user"></i> My Profile</a>
        <a href="notification.php" class="nav-item"><i class="fa-solid fa-bell"></i> Notifications</a>
      </nav>

      <div class="sidebar-footer">
        <a href="index.php" class="nav-item logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-content">
      
      <!-- Top Header -->
      <header class="top-header">
        <div class="search-bar">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" placeholder="Search notes, questions, topics..." />
        </div>
        <div class="header-right">
          <button class="icon-btn"><i class="fa-solid fa-bell"></i><span class="badge-dot"></span></button>
          <div class="user-profile">
            <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Lokesh Avatar" />
            <div class="user-info">
              <span class="user-name">Lokesh</span>
              <span class="user-role">Student</span>
            </div>
          </div>
        </div>
      </header>

      <!-- Dashboard Dashboard Body -->
      <div class="dashboard-body">
        
        <!-- Welcome Banner -->
        <div class="welcome-section">
          <h1>Good afternoon, Lokesh 👋</h1>
          <p>Ready to level up your knowledge today? Here is your daily overview.</p>
        </div>

        <!-- Metric Cards Grid -->
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-icon purple"><i class="fa-solid fa-bolt"></i></div>
            <div class="stat-data">
              <h3>1,180</h3>
              <p>Total XP</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon gold"><i class="fa-solid fa-ranking-star"></i></div>
            <div class="stat-data">
              <h3>#2</h3>
              <p>Global Rank</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon blue"><i class="fa-solid fa-file-lines"></i></div>
            <div class="stat-data">
              <h3>18</h3>
              <p>Notes Shared</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
            <div class="stat-data">
              <h3>32</h3>
              <p>Questions Answered</p>
            </div>
          </div>
        </div>

        <!-- Main Workspace Layout -->
        <div class="content-grid">
          
          <!-- Left Column -->
          <div class="left-column">
            
            <!-- XP Progress Card -->
            <div class="card xp-card">
              <div class="card-header">
                <div>
                  <h2>Next Rank: Master Scholar</h2>
                  <p>Earn 320 more XP to unlock tier III perks</p>
                </div>
                <span class="xp-tag">1,180 / 1,500 XP</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill" style="width: 78.6%;"></div>
              </div>
            </div>

            <!-- Recommended Knowledge -->
            <div class="card">
              <div class="card-header">
                <h2>Recommended Knowledge</h2>
                <a href="#" class="view-all">View All</a>
              </div>
              <div class="knowledge-grid">
                <div class="knowledge-card">
                  <span class="tag purple-tag">Computer Science</span>
                  <h3>Data Structures & Algorithms Cheat Sheet</h3>
                  <p>Comprehensive guide on Time Complexity & Sorting algorithms.</p>
                  <div class="card-footer">
                    <span><i class="fa-solid fa-user"></i> Prof. Miller</span>
                    <span><i class="fa-solid fa-star"></i> 4.9</span>
                  </div>
                </div>
                <div class="knowledge-card">
                  <span class="tag blue-tag">Web Dev</span>
                  <h3>Modern React & Redux Architecture</h3>
                  <p>Best practices for building stateful enterprise apps.</p>
                  <div class="card-footer">
                    <span><i class="fa-solid fa-user"></i> Alex R.</span>
                    <span><i class="fa-solid fa-star"></i> 4.8</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Recent Activity Timeline -->
            <div class="card">
              <div class="card-header">
                <h2>Recent Activity</h2>
              </div>
              <div class="timeline">
                <div class="timeline-item">
                  <div class="timeline-icon green"><i class="fa-solid fa-check"></i></div>
                  <div class="timeline-content">
                    <p>Answered a question in <strong>Database Management Systems</strong></p>
                    <span class="timestamp">2 hours ago • +25 XP</span>
                  </div>
                </div>
                <div class="timeline-item">
                  <div class="timeline-icon purple"><i class="fa-solid fa-upload"></i></div>
                  <div class="timeline-content">
                    <p>Uploaded <strong>VB.NET ADO.NET CRUD Architecture Notes</strong></p>
                    <span class="timestamp">5 hours ago • +50 XP</span>
                  </div>
                </div>
                <div class="timeline-item">
                  <div class="timeline-icon gold"><i class="fa-solid fa-award"></i></div>
                  <div class="timeline-content">
                    <p>Unlocked new badge: <strong>Knowledge Contributor II</strong></p>
                    <span class="timestamp">Yesterday</span>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- Right Column -->
          <div class="right-column">
            
            <!-- Leaderboard Preview -->
            <div class="card">
              <div class="card-header">
                <h2>Leaderboard Preview</h2>
                <a href="#" class="view-all">Full Board</a>
              </div>
              <div class="leaderboard-list">
                <div class="lb-item">
                  <span class="rank gold-rank">1</span>
                  <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Aarav" alt="Avatar" />
                  <div class="lb-info">
                    <h4>Aarav Mehta</h4>
                    <p>1,450 XP</p>
                  </div>
                </div>
                <div class="lb-item active-user">
                  <span class="rank silver-rank">2</span>
                  <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Avatar" />
                  <div class="lb-info">
                    <h4>Lokesh (You)</h4>
                    <p>1,180 XP</p>
                  </div>
                </div>
                <div class="lb-item">
                  <span class="rank bronze-rank">3</span>
                  <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Priya" alt="Avatar" />
                  <div class="lb-info">
                    <h4>Priya Sharma</h4>
                    <p>980 XP</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Earned Badges Section -->
            <div class="card">
              <div class="card-header">
                <h2>Badges Earned</h2>
              </div>
              <div class="badges-grid">
                <div class="badge-item" title="Top Contributor">
                  <div class="badge-icon purple-bg"><i class="fa-solid fa-fire"></i></div>
                  <span>On Fire</span>
                </div>
                <div class="badge-item" title="Quick Helper">
                  <div class="badge-icon blue-bg"><i class="fa-solid fa-bolt"></i></div>
                  <span>Speedy</span>
                </div>
                <div class="badge-item" title="Master Educator">
                  <div class="badge-icon gold-bg"><i class="fa-solid fa-crown"></i></div>
                  <span>Scholar</span>
                </div>
                <div class="badge-item" title="Problem Solver">
                  <div class="badge-icon green-bg"><i class="fa-solid fa-brain"></i></div>
                  <span>Thinker</span>
                </div>
              </div>
            </div>

          </div>

        </div>

      </div>
    </main>

  </div>

</body>
</html>