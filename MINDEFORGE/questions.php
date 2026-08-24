<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MindForge - Questions</title>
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
        <a href="questions.php" class="nav-item active"><i class="fa-solid fa-circle-question"></i> Questions</a>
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
          <input type="text" placeholder="Search questions, errors, topics..." />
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

      <!-- Questions Body -->
      <div class="dashboard-body">
        
        <!-- Page Header & Action -->
        <div class="page-header-row">
          <div>
            <h1>Questions</h1>
            <p>Ask technical questions, get community help, and earn XP for providing answers.</p>
          </div>
          <a href="askque.php"><button class="primary-btn">
            <i class="fa-solid fa-circle-plus"></i> Ask Question
          </button><a/>
        </div>

        <!-- Filter Controls Bar -->
        <div class="card filter-card">
          <div class="questions-filter-bar">
            
            <div class="filter-pills">
              <button class="pill-btn active"><i class="fa-solid fa-clock"></i> Newest</button>
              <button class="pill-btn"><i class="fa-solid fa-fire"></i> Popular</button>
              <button class="pill-btn"><i class="fa-solid fa-circle-notch"></i> Unanswered</button>
            </div>

            <div class="filter-item subject-select">
              <label><i class="fa-solid fa-filter"></i> Subject</label>
              <select>
                <option value="">All Subjects</option>
                <option value="dbms">DBMS & ADO.NET</option>
                <option value="java">Java Programming</option>
                <option value="python">Python Programming</option>
                <option value="cn">Computer Networks</option>
                <option value="se">Software Engineering</option>
              </select>
            </div>

          </div>
        </div>

        <!-- Forum Question List -->
        <div class="questions-list">

          <!-- Question Item 1 -->
          <div class="card question-card">
            <div class="vote-sidebar">
              <button class="upvote-btn active" title="Upvote">
                <i class="fa-solid fa-chevron-up"></i>
              </button>
              <span class="vote-count">18</span>
              <button class="downvote-btn" title="Downvote">
                <i class="fa-solid fa-chevron-down"></i>
              </button>
            </div>

            <div class="question-main">
              <div class="question-header">
                <span class="tag purple-tag">DBMS</span>
                <span class="timestamp">Posted 2 hours ago</span>
              </div>

              <h2 class="question-title">
                <a href="#">How to fix SqlConnection timeout error when performing batch operations in VB.NET ADO.NET?</a>
              </h2>
              
              <p class="question-excerpt">
                I am trying to run an update loop over 500 records using SqlCommand and DataGridView in VB.NET. The program throws a timeout exception after 30 seconds...
              </p>
			  
			  <button class="primary-btn"><i class="fa-solid fa-circle-plus"></i> Give Answer </button><a/>

              <div class="question-footer">
                <div class="author-info">
                  <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Author" />
                  <span class="author-name">Lokesh V.</span>
                </div>
				
                <div class="question-stats">
                  <span class="stat-badge answered"><i class="fa-solid fa-comment-dots"></i> 5 Answers</span>
                  <span class="meta-stat"><i class="fa-solid fa-eye"></i> 142 Views</span>
                  <span class="meta-stat text-green"><i class="fa-solid fa-circle-check"></i> Solved</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Question Item 2 -->
          <div class="card question-card">
            <div class="vote-sidebar">
              <button class="upvote-btn" title="Upvote">
                <i class="fa-solid fa-chevron-up"></i>
              </button>
              <span class="vote-count">12</span>
              <button class="downvote-btn" title="Downvote">
                <i class="fa-solid fa-chevron-down"></i>
              </button>
            </div>

            <div class="question-main">
              <div class="question-header">
                <span class="tag blue-tag">Java</span>
                <span class="timestamp">Posted 5 hours ago</span>
              </div>

              <h2 class="question-title">
                <a href="#">Difference between interface default methods and abstract classes in Java 8+?</a>
              </h2>
              
              <p class="question-excerpt">
                Since Java 8 allows interface default methods, why would we still use abstract classes for system architecture design? Looking for real-world scenarios.
              </p>
			  
			  <button class="primary-btn"><i class="fa-solid fa-circle-plus"></i> Give Answer </button><a/>

              <div class="question-footer">
                <div class="author-info">
                  <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Aarav" alt="Author" />
                  <span class="author-name">Aarav Mehta</span>
                </div>

                <div class="question-stats">
                  <span class="stat-badge answered"><i class="fa-solid fa-comment-dots"></i> 8 Answers</span>
                  <span class="meta-stat"><i class="fa-solid fa-eye"></i> 210 Views</span>
                  <span class="meta-stat text-green"><i class="fa-solid fa-circle-check"></i> Solved</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Question Item 3 -->
          <div class="card question-card">
            <div class="vote-sidebar">
              <button class="upvote-btn" title="Upvote">
                <i class="fa-solid fa-chevron-up"></i>
              </button>
              <span class="vote-count">4</span>
              <button class="downvote-btn" title="Downvote">
                <i class="fa-solid fa-chevron-down"></i>
              </button>
            </div>

            <div class="question-main">
              <div class="question-header">
                <span class="tag gold-tag">Computer Networks</span>
                <span class="timestamp">Posted 1 day ago</span>
              </div>

              <h2 class="question-title">
                <a href="#">How does Subnet Masking work when dividing a Class C IP address into 4 equal subnets?</a>
              </h2>
              
              <p class="question-excerpt">
                Need help understanding CIDR notation and calculating network/broadcast addresses for 192.168.1.0/26 subnet division for exam prep.
              </p>
			  
			  <button class="primary-btn"><i class="fa-solid fa-circle-plus"></i> Give Answer </button><a/>

              <div class="question-footer">
                <div class="author-info">
                  <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Priya" alt="Author" />
                  <span class="author-name">Priya Sharma</span>
                </div>

                <div class="question-stats">
                  <span class="stat-badge open"><i class="fa-solid fa-comment-dots"></i> 0 Answers</span>
                  <span class="meta-stat"><i class="fa-solid fa-eye"></i> 64 Views</span>
                  <span class="meta-stat text-amber"><i class="fa-solid fa-clock"></i> Needs Help</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Question Item 4 -->
          <div class="card question-card">
            <div class="vote-sidebar">
              <button class="upvote-btn" title="Upvote">
                <i class="fa-solid fa-chevron-up"></i>
              </button>
              <span class="vote-count">9</span>
              <button class="downvote-btn" title="Downvote">
                <i class="fa-solid fa-chevron-down"></i>
              </button>
            </div>

            <div class="question-main">
              <div class="question-header">
                <span class="tag green-tag">Python</span>
                <span class="timestamp">Posted 2 days ago</span>
              </div>

              <h2 class="question-title">
                <a href="#">What is the memory overhead difference between List comprehension vs Generator Expressions in Python?</a>
              </h2>
              
              <p class="question-excerpt">
                I am reading large JSON logs. Does yielding items from a generator expression significantly reduce memory consumption compared to standard list comprehensions?
              </p>
			  
			  <button class="primary-btn"><i class="fa-solid fa-circle-plus"></i> Give Answer </button><a/>

              <div class="question-footer">
                <div class="author-info">
                  <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Alex" alt="Author" />
                  <span class="author-name">Alex R.</span>
                </div>

                <div class="question-stats">
                  <span class="stat-badge answered"><i class="fa-solid fa-comment-dots"></i> 3 Answers</span>
                  <span class="meta-stat"><i class="fa-solid fa-eye"></i> 118 Views</span>
                  <span class="meta-stat text-green"><i class="fa-solid fa-circle-check"></i> Solved</span>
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