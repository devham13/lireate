/**
 * Mirror of lireate_blog_prepare_body_html heading normalize + TOC extract (PHP 5.6 compatible logic).
 */

const INLINE_TAG_RE = /<(a|span|strong|em|b|i|u|small|sup|sub|mark|abbr)\b/i;
const BLOCK_TAG_RE = /<(p|div|ul|ol|table|blockquote|h[1-6]|section)\b/i;

export function headingPlainCollapsed(inner) {
  let text = stripTags(String(inner));
  text = decodeEntities(text);
  return text.replace(/\s+/g, ' ').trim();
}

function decodeEntities(text) {
  return String(text)
    .replace(/&nbsp;/gi, ' ')
    .replace(/&amp;/g, '&')
    .replace(/&laquo;/g, '«')
    .replace(/&raquo;/g, '»')
    .replace(/&#(\d+);/g, (_, n) => String.fromCharCode(Number(n)));
}

function charLen(text) {
  return [...String(text)].length;
}

export function headingSentenceBoundaryParts(plain) {
  const s = String(plain);
  if (charLen(s) <= 120) return null;
  const re = /\.\s+/gu;
  let m;
  while ((m = re.exec(s))) {
    const dotPos = m.index;
    if (dotPos < 20) continue;
    const prefix = s.slice(0, dotPos);
    const abbr = prefix.match(/(?:^|\s)([^\s.]{1,4})$/u);
    if (abbr && /^[а-яёa-z]{1,4}$/u.test(abbr[1])) continue;
    const tail = s.slice(m.index + m[0].length).trim();
    if (!tail) continue;
    return [s.slice(0, dotPos + 1).trim(), tail];
  }
  return null;
}

export function headingHasInlineMarkup(inner) {
  return INLINE_TAG_RE.test(inner);
}

export function headingHasMixedContent(inner) {
  const s = String(inner).trim();
  if (!s) return false;
  if (/<br\b/i.test(s)) return true;
  if (BLOCK_TAG_RE.test(s)) return true;
  if (headingHasInlineMarkup(s)) return false;
  const plain = headingPlainCollapsed(s);
  if (charLen(plain) > 120 && headingSentenceBoundaryParts(plain)) return true;
  return false;
}

export function splitHeadingInnerAtSentence(inner) {
  if (headingHasInlineMarkup(inner)) return null;
  const plain = headingPlainCollapsed(inner);
  if (charLen(plain) <= 120) return null;
  const parts = headingSentenceBoundaryParts(plain);
  if (!parts) return null;
  if (/<[a-z]/i.test(inner)) return null;
  const normalized = String(inner).replace(/\s+/g, ' ').trim();
  const m = normalized.match(/^(.{20,}?\.\s+)(.+)$/su);
  if (!m) return parts;
  if (headingPlainCollapsed(normalized) !== plain) return parts;
  const raw = String(inner).match(/^(.{20,}?\.\s+)(.+)$/su);
  if (raw) return [raw[1].trim(), raw[2].trim()];
  return [m[1].trim(), m[2].trim()];
}

export function splitHeadingInner(inner) {
  let html = String(inner);
  let title = html;
  let body = '';
  const block = html.search(BLOCK_TAG_RE);
  const br = html.search(/<br\s*\/?>/i);
  if (block >= 0 && (br < 0 || block < br)) {
    title = html.slice(0, block).trim();
    body = html.slice(block).trim();
  } else if (br >= 0) {
    title = html.slice(0, br).trim();
    body = html.slice(br).replace(/^<br\s*\/?>\s*/i, '').trim();
  }
  title = title.replace(/<br\s*\/?>\s*$/i, '').trim();
  if (!body) {
    const sent = splitHeadingInnerAtSentence(inner);
    if (sent) {
      title = sent[0];
      body = sent[1];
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