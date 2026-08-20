<nav>
  <a href="#" class="nav-link" onclick="setBoldFont(this)">Home</a>
  <a href="#" class="nav-link" onclick="setBoldFont(this)">About</a>
  <a href="#" class="nav-link" onclick="setBoldFont(this)">Services</a>
</nav>

<script>
  function setBoldFont(link) {
    // Remove the 'bold' class from all links
    const links = document.querySelectorAll('.nav-link');
    links.forEach(link => link.classList.remove('bold'));

    // Add the 'bold' class to the clicked link
    link.classList.add('bold');
  }
</script>

<style>
  /* Style for the bold link */
  .nav-link.bold {
    font-weight: bold; /* This makes the font bold */
    background-color: green;
  }
</style>
