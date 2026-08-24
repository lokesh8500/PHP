<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MindForge - Ask a Question</title>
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
        <a href="index.html" class="nav-item"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="knowledge-hub.html" class="nav-item"><i class="fa-solid fa-book-open"></i> Knowledge Hub</a>
        <a href="question.php" class="nav-item active"><i class="fa-solid fa-circle-question"></i> Questions</a>
        <a href="share-knowledge.html" class="nav-item"><i class="fa-solid fa-share-nodes"></i> Share Knowledge</a>
        <a href="leaderboard.html" class="nav-item"><i class="fa-solid fa-trophy"></i> Leaderboard</a>
        <a href="profile.html" class="nav-item"><i class="fa-solid fa-user"></i> My Profile</a>
        <a href="notifications.html" class="nav-item"><i class="fa-solid fa-bell"></i> Notifications</a>
      </nav>

      <div class="sidebar-footer">
        <a href="#" class="nav-item logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </div>
    </aside>

    <!-- Main Content Area (Background Context) -->
    <main class="main-content">
      <header class="top-header">
        <div class="search-bar">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" placeholder="Search questions..." />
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

      <div class="dashboard-body">
        <div class="page-header-row">
          <div>
            <h1>Community Questions</h1>
            <p>Get answers from fellow students and top academic contributors.</p>
          </div>
          <button class="btn btn-primary"><i class="fa-solid fa-plus"></i> Ask Question</button>
        </div>
      </div>
    </main>

  </div>

  <!-- Modal Overlay for Ask a Question Sub-Page -->
  <div class="modal-overlay active">
    <div class="modal-container">
      
      <!-- Modal Header -->
      <div class="modal-header">
        <div class="modal-title-group">
          <h2><i class="fa-solid fa-circle-question"></i> Ask a Question</h2>
          <span class="modal-subtitle">Share your academic query with the MindForge student community</span>
        </div>
        <a href="questions.php" class="modal-close-btn" title="Close"><i class="fa-solid fa-xmark"></i></a>
      </div>

      <!-- Modal Body Split into Form and Tips Sidebar -->
      <div class="modal-body-grid">
        
        <!-- Left: Question Form -->
        <form class="question-form" onsubmit="event.preventDefault();">
          
          <!-- Question Title -->
          <div class="form-group">
            <label for="question-title">Question Title <span class="required-star">*</span></label>
            <input 
              type="text" 
              id="question-title" 
              class="form-control" 
              placeholder="e.g., How to resolve ADO.NET SqlException connection timeout in VB.NET?" 
              required 
            />
            <span class="form-help">Be specific and imagine you're asking a question to another student.</span>
          </div>

          <!-- Subject and Topic Row -->
          <div class="form-row-2col">
            <div class="form-group">
              <label for="question-subject">Subject <span class="required-star">*</span></label>
              <select id="question-subject" class="form-control" required>
                <option value="" disabled selected>Select Subject</option>
                <option value="dbms">Database Management Systems</option>
                <option value="java">Java Programming</option>
                <option value="vbnet">VB.NET Application Dev</option>
                <option value="webtech">Web Technologies (HTML/jQuery)</option>
                <option value="python">Python Programming</option>
                <option value="cpp">C / C++ Programming</option>
              </select>
            </div>

            <div class="form-group">
              <label for="question-topic">Topic / Unit</label>
              <input 
                type="text" 
                id="question-topic" 
                class="form-control" 
                placeholder="e.g., SqlConnection, CRUD, Normalization" 
              />
            </div>
          </div>

          <!-- Detailed Description -->
          <div class="form-group">
            <label for="question-desc">Detailed Description <span class="required-star">*</span></label>
            
            <!-- Basic Formatting Toolbar -->
            <!-- <div class="editor-toolbar">
              <button type="button" class="editor-btn" title="Bold"><i class="fa-solid fa-bold"></i></button>
              <button type="button" class="editor-btn" title="Italic"><i class="fa-solid fa-italic"></i></button>
              <button type="button" class="editor-btn" title="Code Block"><i class="fa-solid fa-code"></i></button>
              <button type="button" class="editor-btn" title="Bullet List"><i class="fa-solid fa-list-ul"></i></button>
              <button type="button" class="editor-btn" title="Insert Image"><i class="fa-solid fa-image"></i></button>
            </div> -->

            <textarea 
              id="question-desc" 
              class="form-control textarea-control" 
              rows="6" 
              placeholder="Include all the details someone would need to answer your question. Include relevant error messages or code snippets..." 
              required
            ></textarea>
          </div>

          <!-- Optional Tags -->
          <div class="form-group">
            <label>Tags <span class="optional-label">(Select up to 4 tags)</span></label>
            <div class="tags-selector">
              <button type="button" class="tag-pill active"><i class="fa-solid fa-check"></i> DBMS</button>
              <button type="button" class="tag-pill active"><i class="fa-solid fa-check"></i> VB.NET</button>
              <button type="button" class="tag-pill">Java</button>
              <button type="button" class="tag-pill">PHP</button>
              <button type="button" class="tag-pill">Python</button>
              <button type="button" class="tag-pill">SQL Server</button>
              <button type="button" class="tag-pill">jQuery</button>
              <button type="button" class="tag-pill">HTML/CSS</button>
            </div>
          </div>

          <!-- Form Action Controls -->
          <div class="form-actions">
            <a href="questions.html" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn primary-btn"><i class="fa-solid fa-paper-plane"></i> Post Question (+10 XP)</button>
          </div>

        </form>

        <!-- Right: Tips Sidebar -->
        <aside class="modal-tips-sidebar">
          <div class="tips-card">
            <h3><i class="fa-solid fa-lightbulb"></i> Tips for Good Questions</h3>
            
            <ul class="tips-list">
              <li>
                <div class="tip-icon blue-icon"><i class="fa-solid fa-bullseye"></i></div>
                <div class="tip-text">
                  <strong>Be specific</strong>
                  <p>State your goal clearly in the title. Summarize the specific technical or conceptual issue you are facing.</p>
                </div>
              </li>

              <li>
                <div class="tip-icon purple-icon"><i class="fa-solid fa-circle-info"></i></div>
                <div class="tip-text">
                  <strong>Add context</strong>
                  <p>Mention your environment, compiler, framework versions, or specific textbook chapter references.</p>
                </div>
              </li>

              <li>
                <div class="tip-icon green-icon"><i class="fa-solid fa-vial-circle-check"></i></div>
                <div class="tip-text">
                  <strong>Show what you tried</strong>
                  <p>Paste the relevant code or query attempts. Explaining where you got stuck helps others guide you faster.</p>
                </div>
              </li>
            </ul>

            <div class="xp-reward-box">
              <div class="xp-badge-icon"><i class="fa-solid fa-bolt"></i></div>
              <div class="xp-reward-text">
                <strong>Earn Community XP</strong>
                <p>Earn <strong>+10 XP</strong> for asking a detailed question and <strong>+15 XP</strong> when you accept a correct answer.</p>
              </div>
            </div>
          </div>
        </aside>

      </div>

    </div>
  </div>

</body>
</html>