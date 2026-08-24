<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MindForge - Notifications</title>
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
        <a href="profile.php" class="nav-item"><i class="fa-solid fa-user"></i> My Profile</a>
        <a href="notifications.php" class="nav-item active"><i class="fa-solid fa-bell"></i> Notifications <span class="nav-badge">3</span></a>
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
          <input type="text" placeholder="Search notifications..." />
        </div>
        <div class="header-right">
          <button class="icon-btn active-bell"><i class="fa-solid fa-bell"></i><span class="badge-dot"></span></button>
          <div class="user-profile">
            <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Lokesh Avatar" />
            <div class="user-info">
              <span class="user-name">Lokesh V.</span>
              <span class="user-role">Student</span>
            </div>
          </div>
        </div>
      </header>

      <!-- Notifications Body -->
      <div class="dashboard-body">
        
        <!-- Page Title & Header Actions -->
        <div class="page-header-row">
          <div>
            <h1>Notifications</h1>
            <p>Stay updated on votes, answers, rank changes, and community activity.</p>
          </div>
          <div class="header-actions">
            <button class="btn btn-secondary"><i class="fa-solid fa-check-double"></i> Mark all as read</button>
            <button class="btn btn-secondary icon-only-btn" title="Notification Settings"><i class="fa-solid fa-sliders"></i></button>
          </div>
        </div>

        <!-- Filter Tabs & Stats Bar -->
        <div class="card filter-card">
          <div class="filter-pills">
            <button class="pill-btn active">All <span class="pill-counter">8</span></button>
            <button class="pill-btn">Unread <span class="pill-counter highlight-counter">3</span></button>
            <button class="pill-btn"><i class="fa-solid fa-circle-check"></i> Best Answers</button>
            <button class="pill-btn"><i class="fa-solid fa-bolt"></i> XP & Ranks</button>
            <button class="pill-btn"><i class="fa-solid fa-award"></i> Badges</button>
          </div>
        </div>

        <!-- Notifications Container Card -->
        <div class="card notifications-container-card">
          
          <div class="notifications-group">
            <div class="group-label">Today</div>
            
            <!-- 1. Unread: Best Answer Selected -->
            <div class="notification-item unread">
              <div class="notif-icon-wrapper green-bg">
                <i class="fa-solid fa-circle-check"></i>
              </div>
              <div class="notif-content">
                <p class="notif-text">
                  <strong>Aarav Mehta</strong> marked your solution on <a href="#" class="notif-link">"How to configure ADO.NET SqlConnection..."</a> as the <strong>Best Answer</strong>.
                </p>
                <div class="notif-meta">
                  <span class="xp-badge-inline">+50 XP</span>
                  <span class="notif-time"><i class="fa-regular fa-clock"></i> 2 hours ago</span>
                </div>
              </div>
              <div class="notif-actions">
                <span class="unread-dot" title="Unread"></span>
                <button class="icon-action-btn" title="Mark as read"><i class="fa-solid fa-check"></i></button>
              </div>
            </div>

            <!-- 2. Unread: Rank Up -->
            <div class="notification-item unread">
              <div class="notif-icon-wrapper gold-bg">
                <i class="fa-solid fa-trophy"></i>
              </div>
              <div class="notif-content">
                <p class="notif-text">
                  <strong>Rank Upgrade!</strong> You climbed to <strong>#2 Rank</strong> on the global Leaderboard. You surpassed <i>Priya Sharma</i>.
                </p>
                <div class="notif-meta">
                  <span class="xp-badge-inline">+100 XP Bonus</span>
                  <span class="notif-time"><i class="fa-regular fa-clock"></i> 4 hours ago</span>
                </div>
              </div>
              <div class="notif-actions">
                <span class="unread-dot" title="Unread"></span>
                <button class="icon-action-btn" title="Mark as read"><i class="fa-solid fa-check"></i></button>
              </div>
            </div>

            <!-- 3. Unread: New Answer Received -->
            <div class="notification-item unread">
              <div class="notif-icon-wrapper blue-bg">
                <i class="fa-solid fa-comment-dots"></i>
              </div>
              <div class="notif-content">
                <p class="notif-text">
                  <strong>Rohan Patel</strong> replied to your question <a href="#" class="notif-link">"Difference between INNER JOIN and LEFT JOIN in SQL?"</a>
                </p>
                <div class="notif-meta">
                  <span class="notif-time"><i class="fa-regular fa-clock"></i> 5 hours ago</span>
                </div>
              </div>
              <div class="notif-actions">
                <span class="unread-dot" title="Unread"></span>
                <button class="icon-action-btn" title="Mark as read"><i class="fa-solid fa-check"></i></button>
              </div>
            </div>

          </div>

          <div class="notifications-group">
            <div class="group-label">Yesterday</div>

            <!-- 4. Read: Badge Unlocked -->
            <div class="notification-item read">
              <div class="notif-icon-wrapper purple-bg">
                <i class="fa-solid fa-certificate"></i>
              </div>
              <div class="notif-content">
                <p class="notif-text">
                  <strong>New Badge Unlocked!</strong> You earned the <span class="badge-tag-inline"><i class="fa-solid fa-database"></i> DBMS Specialist</span> badge for contributing 10+ accepted SQL solutions.
                </p>
                <div class="notif-meta">
                  <span class="notif-time"><i class="fa-regular fa-clock"></i> Yesterday at 3:45 PM</span>
                </div>
              </div>
              <div class="notif-actions">
                <button class="icon-action-btn" title="Remove notification"><i class="fa-solid fa-xmark"></i></button>
              </div>
            </div>

            <!-- 5. Read: Helpful Vote -->
            <div class="notification-item read">
              <div class="notif-icon-wrapper blue-bg">
                <i class="fa-solid fa-thumbs-up"></i>
              </div>
              <div class="notif-content">
                <p class="notif-text">
                  Your note <a href="#" class="notif-link">"Relational Algebra & Normalization Rules"</a> received <strong>12 helpful votes</strong> today.
                </p>
                <div class="notif-meta">
                  <span class="xp-badge-inline">+24 XP</span>
                  <span class="notif-time"><i class="fa-regular fa-clock"></i> Yesterday at 11:20 AM</span>
                </div>
              </div>
              <div class="notif-actions">
                <button class="icon-action-btn" title="Remove notification"><i class="fa-solid fa-xmark"></i></button>
              </div>
            </div>

            <!-- 6. Read: XP Streak -->
            <div class="notification-item read">
              <div class="notif-icon-wrapper orange-bg">
                <i class="fa-solid fa-fire"></i>
              </div>
              <div class="notif-content">
                <p class="notif-text">
                  <strong>7-Day Streak Active!</strong> Keep logging in and contributing daily to maintain your XP multiplier.
                </p>
                <div class="notif-meta">
                  <span class="xp-badge-inline">+15 XP</span>
                  <span class="notif-time"><i class="fa-regular fa-clock"></i> Yesterday at 9:00 AM</span>
                </div>
              </div>
              <div class="notif-actions">
                <button class="icon-action-btn" title="Remove notification"><i class="fa-solid fa-xmark"></i></button>
              </div>
            </div>

          </div>

        </div>

      </div>
    </main>

  </div>

</body>
</html>