() => {
  const leaks = [];
  const vis = document.body ? document.body.innerText : '';
  if (vis.indexOf('](') >= 0 || vis.indexOf('**') >= 0) {
    leaks.push('body:' + vis.slice(0, 80));
  }
  document.querySelectorAll('script[type="application/ld+json"]').forEach((s) => {
    const txt = s.textContent || '';
    if (txt.indexOf('](') >= 0 || txt.indexOf('**') >= 0) {
      leaks.push('jsonld:' + txt.slice(0, 120));
    }
  });
  return leaks.slice(0, 8);
}