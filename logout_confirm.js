// Confirm before navigating to logout.php
document.addEventListener('DOMContentLoaded', function() {
  function confirmLogout(e) {
    e.preventDefault();
    e.stopImmediatePropagation();
    var proceed = confirm('Do you want to leave?');
    if (!proceed) return false;

    // Determine clicked element
    var target = e.currentTarget;
    if (target.tagName.toLowerCase() === 'a') {
      var href = target.getAttribute('href') || 'logout.php';
      // append next=register param
      var sep = href.indexOf('?') === -1 ? '?' : '&';
      window.location.href = href + sep + 'next=register';
    } else {
      // button with onclick or other element — just navigate
      window.location.href = 'logout.php?next=register';
    }

    return true;
  }

  // Attach capturing listeners to anchors that point to logout.php
  document.querySelectorAll('a[href*="logout.php"]').forEach(function(a){
    a.addEventListener('click', confirmLogout, true);
  });

  // Attach to buttons with inline onclick that reference logout.php
  document.querySelectorAll('button[onclick]').forEach(function(btn){
    var v = btn.getAttribute('onclick') || '';
    if (v.indexOf('logout.php') !== -1) {
      btn.addEventListener('click', confirmLogout, true);
    }
  });
});
