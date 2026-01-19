document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.horizontal-accordion').forEach(acc => {
    const tabs = acc.querySelectorAll('.tab');
    const titlesWrapper = document.createElement('div');
    titlesWrapper.className = 'tab-titles';

    tabs.forEach((tab, i) => {
      const title = tab.querySelector('.tab-title');
      const content = tab.querySelector('.tab-content');

      titlesWrapper.appendChild(title);

      if (i === 0) {
        title.classList.add('active');
        content.classList.add('active');
      }

      title.addEventListener('click', () => {
        acc.querySelectorAll('.tab-title, .tab-content').forEach(el => el.classList.remove('active'));
        title.classList.add('active');
        content.classList.add('active');
      });
    });

    acc.insertBefore(titlesWrapper, acc.firstChild);
  });
});
