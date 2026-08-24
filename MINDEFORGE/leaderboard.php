<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MindForge - Knowledge Rankings</title>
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
        <a href="leaderboard.php" class="nav-item active"><i class="fa-solid fa-trophy"></i> Leaderboard</a>
        <a href="profile.php" class="nav-item"><i class="fa-solid fa-user"></i> My Profile</a>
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
          <input type="text" placeholder="Search students, ranks..." />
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

      <!-- Leaderboard Body -->
      <div class="dashboard-body">
        
        <!-- Page Header & Filter Tabs -->
        <div class="page-header-row">
          <div>
            <h1>Knowledge Rankings</h1>
            <p>Recognizing top student contributors based on shared notes, accepted answers, and community engagement.</p>
          </div>
        </div>

        <!-- Category Tabs -->
        <div class="card filter-card">
          <div class="filter-pills">
            <button class="pill-btn active"><i class="fa-solid fa-globe"></i> Overall</button>
            <button class="pill-btn"><i class="fa-solid fa-calendar-days"></i> This Month</button>
            <button class="pill-btn"><i class="fa-solid fa-graduation-cap"></i> My Semester</button>
            <button class="pill-btn"><i class="fa-solid fa-book"></i> My Subject</button>
          </div>
        </div>

        <!-- Top 3 Podium Cards -->
        <div class="podium-grid">
          
          <!-- Rank 2: Silver -->
          <div class="card podium-card rank-2">
            <div class="podium-badge silver-badge"><i class="fa-solid fa-award"></i> #2</div>
            <div class="podium-avatar-wrapper">
              <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Lokesh Avatar" />
              <span class="status-indicator">You</span>
            </div>
            <h3>Lokesh V.</h3>
            <span class="podium-subtitle">Semester 4 • BCA</span>
            <div class="podium-xp"><i class="fa-solid fa-bolt"></i> 1,180 XP</div>
            
            <div class="podium-badges">
              <span class="badge-chip purple-bg" title="Top Contributor"><i class="fa-solid fa-fire"></i> On Fire</span>
              <span class="badge-chip blue-bg" title="Quick Helper"><i class="fa-solid fa-bolt"></i> Speedy</span>
            </div>
          </div>

          <!-- Rank 1: Gold -->
          <div class="card podium-card rank-1">
            <div class="podium-badge gold-badge"><i class="fa-solid fa-crown"></i> #1</div>
            <div class="podium-avatar-wrapper gold-ring">
              <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Aarav" alt="Aarav Avatar" />
            </div>
            <h3>Aarav Mehta</h3>
            <span class="podium-subtitle">Semester 4 • BCA</span>
            <div class="podium-xp gold-text"><i class="fa-solid fa-bolt"></i> 1,450 XP</div>
            
            <div class="podium-badges">
              <span class="badge-chip gold-bg" title="Master Educator"><i class="fa-solid fa-crown"></i> Scholar</span>
              <span class="badge-chip green-bg" title="Problem Solver"><i class="fa-solid fa-brain"></i> Thinker</span>
            </div>
          </div>

          <!-- Rank 3: Bronze -->
          <div class="card podium-card rank-3">
            <div class="podium-badge bronze-badge"><i class="fa-solid fa-medal"></i> #3</div>
            <div class="podium-avatar-wrapper">
              <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Priya" alt="Priya Avatar" />
            </div>
            <h3>Priya Sharma</h3>
            <span class="podium-subtitle">Semester 4 • BCA</span>
            <div class="podium-xp"><i class="fa-solid fa-bolt"></i> 980 XP</div>
            
            <div class="podium-badges">
              <span class="badge-chip blue-bg" title="Resource Author"><i class="fa-solid fa-book"></i> Curator</span>
            </div>
          </div>

        </div>

        <!-- Detailed Ranked Table -->
        <div class="card leaderboard-table-card">
          <div class="card-header">
            <h2>Global Leaderboard Standings</h2>
            <span class="meta-stat">Updated hourly</span>
          </div>

          <div class="table-responsive">
            <table class="leaderboard-table">
              <thead>
                <tr>
                  <th style="width: 80px;">Position</th>
                  <th>Student</th>
                  <th>XP Progress</th>
                  <th style="text-align: center;">Contributions</th>
                  <th style="text-align: center;">Reputation Score</th>
                </tr>
              </thead>
              <tbody>
                
                <!-- Rank 1 -->
                <tr>
                  <td class="rank-col"><span class="rank-number gold-rank">#1</span></td>
                  <td>
                    <div class="student-cell">
                      <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Aarav" alt="Avatar" />
                      <div>
                        <span class="student-name">Aarav Mehta</span>
                        <span class="student-sub">Semester 4 • Java Expert</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="table-xp-wrapper">
                      <span class="xp-value">1,450 XP</span>
                      <div class="table-progress-bar"><div class="table-progress-fill" style="width: 96%;"></div></div>
                    </div>
                  </td>
                  <td style="text-align: center;">
                    <span class="contrib-tag">24 Notes • 45 Answers</span>
                  </td>
                  <td style="text-align: center;">
                    <span class="reputation-score"><i class="fa-solid fa-star"></i> 98%</span>
                  </td>
                </tr>

                <!-- Rank 2: Logged-in User Highlight -->
                <tr class="highlight-row">
                  <td class="rank-col"><span class="rank-number silver-rank">#2</span></td>
                  <td>
                    <div class="student-cell">
                      <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Avatar" />
                      <div>
                        <span class="student-name">Lokesh V. <span class="you-pill">You</span></span>
                        <span class="student-sub">Semester 4 • DBMS Specialist</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="table-xp-wrapper">
                      <span class="xp-value">1,180 XP</span>
                      <div class="table-progress-bar"><div class="table-progress-fill" style="width: 78%;"></div></div>
                    </div>
                  </td>
                  <td style="text-align: center;">
                    <span class="contrib-tag">18 Notes • 32 Answers</span>
                  </td>
                  <td style="text-align: center;">
                    <span class="reputation-score"><i class="fa-solid fa-star"></i> 96%</span>
                  </td>
                </tr>

                <!-- Rank 3 -->
                <tr>
                  <td class="rank-col"><span class="rank-number bronze-rank">#3</span></td>
                  <td>
                    <div class="student-cell">
                      <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Priya" alt="Avatar" />
                      <div>
                        <span class="student-name">Priya Sharma</span>
                        <span class="student-sub">Semester 4 • Python Contributor</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="table-xp-wrapper">
                      <span class="xp-value">980 XP</span>
                      <div class="table-progress-bar"><div class="table-progress-fill" style="width: 65%;"></div></div>
                    </div>
                  </td>
                  <td style="text-align: center;">
                    <span class="contrib-tag">14 Notes • 22 Answers</span>
                  </td>
                  <td style="text-align: center;">
                    <span class="reputation-score"><i class="fa-solid fa-star"></i> 94%</span>
                  </td>
                </tr>

                <!-- Rank 4 -->
                <tr>
                  <td class="rank-col"><span class="rank-number">#4</span></td>
                  <td>
                    <div class="student-cell">
                      <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Alex" alt="Avatar" />
                      <div>
                        <span class="student-name">Alex R.</span>
                        <span class="student-sub">Semester 4 • Web Architecture</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="table-xp-wrapper">
                      <span class="xp-value">840 XP</span>
                      <div class="table-progress-bar"><div class="table-progress-fill" style="width: 56%;"></div></div>
                    </div>
                  </td>
                  <td style="text-align: center;">
                    <span class="contrib-tag">10 Notes • 19 Answers</span>
                  </td>
                  <td style="text-align: center;">
                    <span class="reputation-score"><i class="fa-solid fa-star"></i> 91%</span>
                  </td>
                </tr>

                <!-- Rank 5 -->
                <tr>
                  <td class="rank-col"><span class="rank-number">#5</span></td>
                  <td>
                    <div class="student-cell">
                      <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=ProfMiller" alt="Avatar" />
                      <div>
                        <span class="student-name">Rohan Patel</span>
                        <span class="student-sub">Semester 4 • Networks Assistant</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="table-xp-wrapper">
                      <span class="xp-value">720 XP</span>
                      <div class="table-progress-bar"><div class="table-progress-fill" style="width: 48%;"></div></div>
                    </div>
                  </td>
                  <td style="text-align: center;">
                    <span class="contrib-tag">8 Notes • 15 Answers</span>
                  </td>
                  <td style="text-align: center;">
                    <span class="reputation-score"><i class="fa-solid fa-star"></i> 89%</span>
                  </td>
                </tr>

              </tbody>
            </table>
          </div>

        </div>

      </div>
    </main>

  </div>

</body>
</html>