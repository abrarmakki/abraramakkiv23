
document.addEventListener('DOMContentLoaded', () => {
  // لو موجودة بصفحات ثانية ما يضر، هنا نتأكد قبل ما نربط الأحداث
  const container   = document.querySelector('.container');
  const registerBtn = document.querySelector('.Register-btn');
  const loginBtn    = document.querySelector('.login-btn');

  if (registerBtn && container) {
    registerBtn.addEventListener('click', () => container.classList.add('active'));
  }
  if (loginBtn && container) {
    loginBtn.addEventListener('click', () => container.classList.remove('active'));
  }

  // التبديل للقائمة المنسدلة
  const toggleBtn  = document.querySelector('.toggle_btn');
  const dropdown   = document.querySelector('.dropdown_menu');
  const icon       = toggleBtn ? toggleBtn.querySelector('i') : null;

  if (toggleBtn && dropdown) {
    toggleBtn.addEventListener('click', () => {
      dropdown.classList.toggle('open');
      if (icon) {
        // استخدم className مو classList
        icon.className = dropdown.classList.contains('open')
          ? 'fa-solid fa-xmark'
          : 'fa-solid fa-bars';
      }
    });
  }
});

