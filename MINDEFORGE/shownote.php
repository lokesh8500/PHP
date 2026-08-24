<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MindForge - Knowledge Hub</title>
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
        <a href="shownote.php" class="nav-item active"><i class="fa-solid fa-book-open"></i> Knowledge Hub</a>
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
          <input type="text" placeholder="Search notes, topics and subjects..." />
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

      <!-- Knowledge Hub Body -->
      <div class="dashboard-body">
        
        <!-- Page Header & Action -->
        <div class="page-header-row">
          <div>
            <h1>Knowledge Hub</h1>
            <p>Access and download community-curated BCA study materials and notes.</p>
          </div>
          <a href="shareknowledge.php"><button class="primary-btn">
            <i class="fa-solid fa-plus"></i> Share Knowledge
          </button></a>
        </div>

        <!-- Filter Controls Bar -->
        <div class="card filter-card">
          <div class="filter-group">
            <div class="filter-item">
              <label><i class="fa-solid fa-layer-group"></i> Semester</label>
              <select>
                <option value="">All Semesters</option>
                <option value="1">Semester 1</option>
                <option value="2">Semester 2</option>
                <option value="3">Semester 3</option>
                <option value="4" selected>Semester 4</option>
              </select>
            </div>

            <div class="filter-item">
              <label><i class="fa-solid fa-book"></i> Subject</label>
              <select>
                <option value="">All Subjects</option>
                <option value="dbms">DBMS & ADO.NET</option>
                <option value="java">Java Programming</option>
                <option value="python">Python Programming</option>
                <option value="cn">Computer Networks</option>
                <option value="se">Software Engineering</option>
              </select>
            </div>

            <div class="filter-item">
              <label><i class="fa-solid fa-tags"></i> Topic</label>
              <select>
                <option value="">All Topics</option>
                <option value="sql">SQL & Joins</option>
                <option value="oop">Object-Oriented Programming</option>
                <option value="tcp">TCP/IP Protocol</option>
                <option value="agile">Agile Development</option>
              </select>
            </div>

            <div class="filter-item">
              <label><i class="fa-solid fa-file-lines"></i> Content Type</label>
              <select>
                <option value="">All Types</option>
                <option value="pdf">Lecture Notes (PDF)</option>
                <option value="cheatsheet">Cheat Sheet</option>
                <option value="lab">Lab Manuals</option>
                <option value="qb">Question Bank</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Notes Grid -->
        <div class="hub-grid">
          
          <!-- Card 1 -->
          <div class="card note-card">
            <div class="note-card-top">
              <span class="tag purple-tag">DBMS</span>
              <span class="rating"><i class="fa-solid fa-star"></i> 4.9</span>
            </div>
            <h3>Database Management Systems & ADO.NET Architecture</h3>
            <p>Complete guide covering Relational Algebra, SQL Server CRUD operations, and SqlConnection setup in VB.NET.</p>
            
            <div class="author-info">
              <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Author" />
              <div>
                <span class="author-name">Lokesh V.</span>
                <span class="meta-date">Uploaded Aug 12, 2026</span>
              </div>
            </div>

            <div class="note-card-footer">
              <span class="meta-stat"><i class="fa-solid fa-download"></i> 342 downloads</span>
              <div class="card-actions">
                <button class="btn-secondary"><i class="fa-solid fa-eye"></i> View</button>
                <button class="btn-primary-sm"><i class="fa-solid fa-file-arrow-down"></i> Download</button>
              </div>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="card note-card">
            <div class="note-card-top">
              <span class="tag blue-tag">Java</span>
              <span class="rating"><i class="fa-solid fa-star"></i> 4.8</span>
            </div>
            <h3>Java OOP Concepts & Exception Handling</h3>
            <p>In-depth breakdown of Inheritance, Polymorphism, Interfaces, and custom Exception Handling mechanisms with examples.</p>
            
            <div class="author-info">
              <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Aarav" alt="Author" />
              <div>
                <span class="author-name">Aarav Mehta</span>
                <span class="meta-date">Uploaded Aug 10, 2026</span>
              </div>
            </div>

            <div class="note-card-footer">
              <span class="meta-stat"><i class="fa-solid fa-download"></i> 218 downloads</span>
              <div class="card-actions">
                <button class="btn-secondary"><i class="fa-solid fa-eye"></i> View</button>
                <button class="btn-primary-sm"><i class="fa-solid fa-file-arrow-down"></i> Download</button>
              </div>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="card note-card">
            <div class="note-card-top">
              <span class="tag green-tag">Python</span>
              <span class="rating"><i class="fa-solid fa-star"></i> 4.7</span>
            </div>
            <h3>Python Data Structures & Algorithm Cheat Sheet</h3>
            <p>Quick reference for Lists, Dictionaries, Tuples, Sets, Sorting algorithms, and Big-O time complexity.</p>
            
            <div class="author-info">
              <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Priya" alt="Author" />
              <div>
                <span class="author-name">Priya Sharma</span>
                <span class="meta-date">Uploaded Aug 08, 2026</span>
              </div>
            </div>

            <div class="note-card-footer">
              <span class="meta-stat"><i class="fa-solid fa-download"></i> 189 downloads</span>
              <div class="card-actions">
                <button class="btn-secondary"><i class="fa-solid fa-eye"></i> View</button>
                <button class="btn-primary-sm"><i class="fa-solid fa-file-arrow-down"></i> Download</button>
              </div>
            </div>
          </div>

          <!-- Card 4 -->
          <div class="card note-card">
            <div class="note-card-top">
              <span class="tag gold-tag">Computer Networks</span>
              <span class="rating"><i class="fa-solid fa-star"></i> 4.9</span>
            </div>
            <h3>OSI Model & TCP/IP Protocol Suite Handouts</h3>
            <p>Detailed visual breakdowns of network layers, IP addressing schemes, Subnetting calculations, and Routing protocols.</p>
            
            <div class="author-info">
              <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=ProfMiller" alt="Author" />
              <div>
                <span class="author-name">Prof. Miller</span>
                <span class="meta-date">Uploaded Aug 04, 2026</span>
              </div>
            </div>

            <div class="note-card-footer">
              <span class="meta-stat"><i class="fa-solid fa-download"></i> 512 downloads</span>
              <div class="card-actions">
                <button class="btn-secondary"><i class="fa-solid fa-eye"></i> View</button>
                <button class="btn-primary-sm"><i class="fa-solid fa-file-arrow-down"></i> Download</button>
              </div>
            </div>
          </div>

          <!-- Card 5 -->
          <div class="card note-card">
            <div class="note-card-top">
              <span class="tag purple-tag">Software Eng.</span>
              <span class="rating"><i class="fa-solid fa-star"></i> 4.6</span>
            </div>
            <h3>Agile Methodology & SDLC Case Studies</h3>
            <p>Explores Scrum, Kanban, Requirement Analysis, UML Diagram creation, and modern Software Testing methodologies.</p>
            
            <div class="author-info">
              <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Alex" alt="Author" />
              <div>
                <span class="author-name">Alex R.</span>
                <span class="meta-date">Uploaded Jul 28, 2026</span>
              </div>
            </div>

            <div class="note-card-footer">
              <span class="meta-stat"><i class="fa-solid fa-download"></i> 145 downloads</span>
              <div class="card-actions">
                <button class="btn-secondary"><i class="fa-solid fa-eye"></i> View</button>
                <button class="btn-primary-sm"><i class="fa-solid fa-file-arrow-down"></i> Download</button>
              </div>
            </div>
          </div>

          <!-- Card 6 -->
          <div class="card note-card">
            <div class="note-card-top">
              <span class="tag blue-tag">Java</span>
              <span class="rating"><i class="fa-solid fa-star"></i> 4.9</span>
            </div>
            <h3>Java JDBC Database Connectivity Lab Guide</h3>
            <p>Practical step-by-step code snippets for connecting Java applications to MySQL databases with PreparedStatement examples.</p>
            
            <div class="author-info">
              <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Lokesh" alt="Author" />
              <div>
                <span class="author-name">Lokesh V.</span>
                <span class="meta-date">Uploaded Jul 20, 2026</span>
              </div>
            </div>

            <div class="note-card-footer">
              <span class="meta-stat"><i class="fa-solid fa-download"></i> 276 downloads</span>
              <div class="card-actions">
                <button class="btn-secondary"><i class="fa-solid fa-eye"></i> View</button>
                <button class="btn-primary-sm"><i class="fa-solid fa-file-arrow-down"></i> Download</button>
              </div>
            </div>
          </div>

        </div>

      </div>
    </main>

  </div>

</body>
</html>