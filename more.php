<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Forum Sidebar</title>
  <style>
    /* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* Layout */
.container {
  display: flex;
  min-height: 100vh;
}

.sidebar {
  background-color: #2c3e50;
  color: #ecf0f1;
  width: 250px;
  min-height: 100vh;
  padding: 20px 0;
  transition: all 0.3s ease;
}

.sidebar-header {
  text-align: center;
  margin-bottom: 30px;
}

.sidebar-header h2 {
  font-size: 24px;
  color: #ecf0f1;
  margin-right: 110px;
}

.nav-list {
  list-style-type: none;
  padding: 0;
}

.nav-list li {
  padding: 15px 20px;
}

.nav-list li a {
  text-decoration: none;
  color: #ecf0f1;
  font-size: 22px;
  display: flex;
  align-items: center;
  transition: background 0.3s ease;
}

.nav-list li a i {
  margin-right: 10px;
}

.nav-list li a:hover {
  background-color: #34495e;
  border-left: 4px solid #1abc9c;
  padding-left: 16px;
}

.content {
  flex: 1;
  padding: 40px;
  background-color: #f4f4f4;
}

/* Responsive */
@media screen and (max-width: 768px) {
  .container {
    flex-direction: column;
  }

  .sidebar {
    width: 100%;
    height: auto;
  }

  .nav-list li {
    padding: 10px;
  }



  .content {
    padding: 20px;
  }
}

  </style>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
  <div class="container">
    <nav class="sidebar">
      <div class="sidebar-header">
        <h2>Forum</h2>
      </div>
      <ul class="nav-list">
        <li><a href="#"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="#"><i class="fas fa-comments"></i> Discussions</a></li>
        <li><a href="#"><i class="fas fa-user-friends"></i> Members</a></li>
        <li><a href="#"><i class="fas fa-tags"></i> Categories</a></li>
        <li><a href="#"><i class="fas fa-bookmark"></i> Bookmarks</a></li>
        <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
      </ul>
    </nav>
    
    <main class="content">
      <h1>Welcome to the Forum!</h1>
      <p>This is your main forum content area.</p>
    </main>
  </div>
</body>
</html>
