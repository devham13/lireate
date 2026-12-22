/**
 * Mirror of lireate_blog_prepare_body_html heading normalize + TOC extract (PHP 5.6 compatible logic).
 */

export function headingHasMixedContent(inner) {
  const s = String(inner).trim();
  if (!s) return false;
  if (/<br\b/i.test(s)) return true;
  if (/<(p|div|ul|ol|table|blockquote|h[1-6]|section)\b/i.test(s)) return true;
  if (/\r?\n\s*\S/.test(s)) return true;
  const plain = stripTags(s);
  if (plain.length > 120) return true;
  if (plain.length > 140 && /\r?\n/.test(plain)) return true;
  return false;
}

export function splitHeadingInner(inner) {
  let html = String(inner);
  let title = html;
  let body = '';
  const block = html.search(/<(p|div|ul|ol|table|blockquote|h[1-6]|section)\b/i);
  const br = html.search(/<br\s*\/?>/i);
  if (block >= 0 && (br < 0 || block < br)) {
    title = html.slice(0, block).trim();
    body = html.slice(block).trim();
  } else if (br >= 0) {
    title = html.slice(0, br).trim();
    body = html.slice(br).replace(/^<br\s*\/?>\s*/i, '').trim();
  }
  title = title.replace(/<br\s*\/?>\s*$/i, '').trim();
  if (!body && /\r?\n/.test(html)) {
    const nl = html.search(/\r?\n/);
    if (nl >= 0) {
      title = html.slice(0, nl).trim();
      body = html.slice(nl).replace(/^\r?\n+/, '').trim();
    }
  }
  if (!body) {
    const plain = stripTags(html);
    if (plain.length > 120) {
      const dot = plain.search(/\.\s+/);
      if (dot >= 20 && dot <= 200) {
        title = plain.slice(0, dot + 1).trim();
        body = plain.slice(dot + 1).trim();
      } else {
        title = plain.slice(0, 120).trim();
        body = plain.slice(120).trim();
      }
      title = title.replace(/<[^>]+>/g, '').trim();
    }
  }
  if (body && !/^<(p|div)\b/i.test(body)) {
    body = `<p class="lireate-blog-heading-lead">${body}</p>`;
  }
  return { title, body };
}

export function headingTitleText(inner) {
  return stripTags(splitHeadingInner(inner).title).trim();
}

function stripTags(html) {
  return String(html)
    .replace(/<[^>]+>/g, ' ')
    .replace(/\s+/g, ' ')
    .trim();
}

export function normalizeMixedHeadings(html) {
  let out = String(html);
  for (const tag of ['h2', 'h3']) {
    const re = new RegExp(`<${tag}(\\s[^>]*)?>([\\s\\S]*?)<\\/${tag}>`, 'gi');
    out = out.replace(re, (full, attrs = '', inner) => {
      if (!headingHasMixedContent(inner)) return full;
      const { title, body } = splitHeadingInner(inner);
      if (!body) return full;
      return `<${tag}${attrs}>${title}</${tag}>${body}`;
    });
  }
  return out;
}

export function extractToc(html) {
  const items = [];
  const re = /<(h2|h3)\b[^>]*\sid=["']([^"']+)["'][^>]*>([\s\S]*?)<\/\1>/gi;
  let m;
  while ((m = re.exec(html))) {
    items.push({ id: m[2], text: headingTitleText(m[3]) });
  }
  return items;
}

function slugifyHeading(text) {
  const pairs = {
    а: 'a', б: 'b', в: 'v', г: 'g', д: 'd', е: 'e', ё: 'e', ж: 'zh', з: 'z', и: 'i', й: 'y',
    к: 'k', л: 'l', м: 'm', н: 'n', о: 'o', п: 'p', р: 'r', с: 's', т: 't', у: 'u', ф: 'f',
    х: 'h', ц: 'c', ч: 'ch', ш: 'sh', щ: 'sch', ъ: '', ы: 'y', ь: '', э: 'e', ю: 'yu', я: 'ya',
  };
  let out = stripTags(text).toLowerCase();
  let slug = '';
  for (const ch of out) {
    if (pairs[ch]) slug += pairs[ch];
    else if (/[a-z0-9]/.test(ch)) slug += ch;
    else if (slug && !slug.endsWith('-')) slug += '-';
  }
  return slug.replace(/-+/g, '-').replace(/^-|-$/g, '');
}

export function ensureHeadingIds(html) {
  const used = new Set();
  return String(html).replace(/<(h2|h3)(\s[^>]*)?>([\s\S]*?)<\/\1>/gi, (full, tag, attrs = '', inner) => {
    if (/\bid\s*=/.test(attrs)) return full;
    let base = slugifyHeading(headingTitleText(inner)) || 'section';
    let id = base;
    let n = 2;
    while (used.has(id)) {
      id = `${base}-${n++}`;
    }
    used.add(id);
    return `<${tag}${attrs} id="${id}">${inner}</${tag}>`;
  });
}

export function prepareBodyHtml(html) {
  let out = normalizeMixedHeadings(html);
  out = ensureHeadingIds(out);
  return out;
}