<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MindForge - Share Knowledge</title>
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
        <a href="shareknowledge.php" class="nav-item active"><i class="fa-solid fa-share-nodes"></i> Share Knowledge</a>
        <a href="leaderboard.php" class="nav-item"><i class="fa-solid fa-trophy"></i> Leaderboard</a>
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

      <!-- Share Knowledge Body -->
      <div class="dashboard-body">
        
        <!-- Page Header -->
        <div class="welcome-section">
          <h1>Share Knowledge</h1>
          <p>Contribute your notes, guides, and study materials to help peer scholars grow.</p>
        </div>

        <!-- Info Box -->
        <div class="card info-box-card">
          <div class="info-box-icon">
            <i class="fa-solid fa-bolt"></i>
          </div>
          <div class="info-box-content">
            <h4>Earn XP & Unlock Badges!</h4>
            <p>Every approved contribution earns you <strong>+50 XP</strong>. High-rated notes give you bonus multipliers towards your global rank.</p>
          </div>
        </div>

        <!-- Two-Column Workspace -->
        <div class="content-grid share-grid">
          
          <!-- Upload Form Column -->
          <div class="left-column">
            <div class="card form-card">
              <div class="card-header">
                <h2>Contribution Details</h2>
              </div>

              <form class="upload-form" onsubmit="return false;">
                
                <!-- Document Title -->
                <div class="form-group">
                  <label for="doc-title">Document Title <span class="required">*</span></label>
                  <input type="text" id="doc-title" placeholder="e.g., Complete DBMS SQL Joins & Normalization Guide" />
                </div>

                <!-- Subject & Topic Row -->
                <div class="form-row">
                  <div class="form-group">
                    <label for="doc-subject">Subject <span class="required">*</span></label>
                    <select id="doc-subject">
                      <option value="">Select Subject</option>
                      <option value="dbms" selected>DBMS & ADO.NET</option>
                      <option value="java">Java Programming</option>
                      <option value="python">Python Programming</option>
                      <option value="cn">Computer Networks</option>
                      <option value="se">Software Engineering</option>
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="doc-topic">Topic <span class="required">*</span></label>
                    <input type="text" id="doc-topic" placeholder="e.g., Relational Algebra & SQL" value="Relational Algebra & SQL" />
                  </div>
                </div>

                <!-- Description -->
                <div class="form-group">
                  <label for="doc-desc">Description</label>
                  <textarea id="doc-desc" rows="4" placeholder="Briefly explain what this study material covers..."></textarea>
                </div>

                <!-- Drag & Drop Upload Zone -->
                <div class="form-group">
                  <label>Upload File <span class="required">*</span></label>
                  <div class="dropzone">
                    <div class="dropzone-icon">
                      <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <h4>Drag and drop your file here, or <span class="browse-link">browse</span></h4>
                    <p class="dropzone-hint">Supported formats: <strong>PDF, DOCX, PPTX</strong> (Max file size: 25MB)</p>
                  </div>
                </div>

                <!-- Form Action Buttons -->
                <div class="form-actions">
                  <button type="button" class="btn-secondary">Cancel</button>
                  <button type="submit" class="primary-btn">
                    <i class="fa-solid fa-paper-plane"></i> Publish Knowledge
                  </button>
                </div>

              </form>
            </div>
          </div>

          <!-- Live Card Preview Column -->
          <div class="right-column">
            <div class="card preview-container">
              <div class="card-header">
                <h2>Card Preview</h2>
                <span class="live-tag"><i class="fa-solid fa-eye"></i> Live</span>
              </div>
              <p class="preview-subtext">This is how your note will appear in the Knowledge Hub.</p>

              <!-- Preview Card -->
              <div class="card note-card preview-card-item">
                <div class="note-card-top">
                  <span class="tag purple-tag" id="preview-tag">DBMS</span>
                  <span class="rating"><i class="fa-solid fa-star"></i> New</span>
                </div>
                <h3 id="preview-title">Complete DBMS SQL Joins & Normalization Guide</h3>
                <p id="preview-desc">In-depth summary covering 1NF to 3NF, ER diagrams, and practical SQL query examples for semester revision.</p>
                
                <div class="author-info">
                  <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Author" />
                  <div>
                    <span class="author-name">Lokesh V. (You)</span>
                    <span class="meta-date">Just now</span>
                  </div>
                </div>

                <div class="note-card-footer">
                  <span class="meta-stat"><i class="fa-solid fa-download"></i> 0 downloads</span>
                  <div class="card-actions">
                    <button class="btn-secondary" disabled><i class="fa-solid fa-eye"></i> View</button>
                    <button class="btn-primary-sm" disabled><i class="fa-solid fa-file-arrow-down"></i> Download</button>
                  </div>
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