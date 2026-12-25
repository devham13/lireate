#!/usr/bin/env python3
"""Quality gate for data/new-service-pages/content/*.json. Usage: quality.py [slug ...]"""
import json,re,sys,os,collections
R=os.path.join(os.getcwd(),'data/new-service-pages');C=os.environ.get('LIREATE_NSP_CONTENT_DIR',os.path.join(R,'content'))
_GK_PATH=os.path.join(R,'gk-articles.json')
_GK=json.load(open(_GK_PATH,encoding='utf-8')) if os.path.isfile(_GK_PATH) else {}
_GK_ART=_GK.get('articles',{})
_GK_TOC=_GK.get('part4_toc_hash','')
_GK_FORBIDDEN=set(_GK.get('forbidden_consultant_law_ids',[]))
_GK_ARTICLE_RE=re.compile(r'(?:ст\.?|статья)\s*\.?\s*(\d{3,4})\b',re.I)
_GK_HASH_RE=re.compile(r'consultant\.ru/document/cons_doc_LAW_64629/([a-f0-9]{40})')
_MD_FORBIDDEN=re.compile(r'\[.+?\]\(.+?\)|\*\*.+?\*\*|`[^`]+`')
_GK1477='9489e6b560df698055655d14f93f770f826b9b8b'
def _gk_article_from_label(label):
    nums=_GK_ARTICLE_RE.findall(label or '')
    return nums[0] if nums else None
def _check_gk_url(label,url):
    errs=[]
    if not url or 'consultant.ru' not in url.lower():
        return errs
    for law in _GK_FORBIDDEN:
        if 'LAW_%s'%law in url:
            errs.append('запрещённый consultant LAW_%s'%law);return errs
    m=_GK_HASH_RE.search(url)
    if not m:
        return errs
    h=m.group(1); art=_gk_article_from_label(label)
    if h==_GK_TOC and art:
        errs.append('ссылка ГК ведёт на оглавление ч.4, а не ст. %s'%art)
    if art and art in _GK_ART and h!=_GK_ART[art]:
        errs.append('URL ГК не совпадает со ст. %s в подписи'%art)
    if h==_GK1477 and art and art!='1477':
        errs.append('хэш ст. 1477 подписан как ст. %s'%art)
    return errs
def _meta_no_markdown(d):
    errs=[]
    for k in ('title','description','h1'):
        v=d.get(k,'')
        if isinstance(v,str) and _MD_FORBIDDEN.search(v):
            errs.append('markdown в поле %s'%k)
    ans=d.get('answer') or {}
    v=ans.get('question','')
    if isinstance(v,str) and _MD_FORBIDDEN.search(v):
        errs.append('markdown в answer.question')
    for i,v in enumerate(d.get('hero_points') or []):
        if isinstance(v,str) and _MD_FORBIDDEN.search(v):
            errs.append('markdown в hero_points[%d]'%i)
    for i,f in enumerate(d.get('faq') or []):
        if _MD_FORBIDDEN.search(f.get('q','')):
            errs.append('markdown в faq[%d].q'%i)
    return errs
from lireate_new_services_thresholds import (  # noqa: E402
    MIN_UNIQUE_BODY_CHARS,
    SEO_LAYOUT_MIN_UNIQUE_BODY_CHARS,
)
plan=json.load(open(os.path.join(R,'plan.json'),encoding='utf-8'))
plan=plan if isinstance(plan,list) else plan.get('pages',plan)
ev={}
for p in plan:
    s=p.get('slug') or (p.get('url') or '').rstrip('/').split('/')[-1]
    ev[s]=p
BAD=['Показать ','Выделить совпадение','Тема страницы','материалы сверены','По услуге «','В разделе «','в блоке «','опираемся на практику','Напоминаем:','бриф','LIREATE','гарантируем','№ 1','уникальный подход',
     'Практический совет по запросу','расширения свидетельства','расширение свидетельства','в том же регионе с той же организационно-правовой формой','свободно в регионе','Дополнительно по теме',
     'окно для возражен','https://…','экспертиза может попросить убрать','приостановит рассмотрение','приостановить движение дела']
def split(t): return [x.strip() for x in re.split(r'(?<=[.!?])\s+',t) if len(x.strip())>45]
def texts(d):
    o=[d.get('lead',''),d.get('answer',{}).get('text','')]
    for s in d.get('sections',[]):
        for b in s.get('blocks',[]):
            if b.get('type')=='h3': continue
            if b.get('text'): o.append(b['text'])
            for i in b.get('items',[]): o.append(i if isinstance(i,str) else i.get('title','')+'. '+i.get('text',''))
            for r in b.get('rows',[]): o.append(' | '.join(map(str,r)))
    for f in d.get('faq',[]): o.append(f.get('a',''))
    return [re.sub(r'\[([^\]]+)\]\([^)]+\)',r'\1',x) for x in o if x]
def body_raw_strings(d):
    o=[d.get('lead',''),d.get('description',''),d.get('answer',{}).get('text','')]
    o.extend(d.get('hero_points') or [])
    for s in d.get('sections',[]):
        for b in s.get('blocks',[]):
            if b.get('text'): o.append(b['text'])
            for i in b.get('items',[]):
                o.append(i if isinstance(i,str) else (i.get('title','')+' '+i.get('text','')).strip())
            if b.get('title'): o.append(b['title'])
    for f in d.get('faq',[]):
        o.extend([f.get('q',''),f.get('a','')])
    if d.get('cta'):
        o.extend([d['cta'].get('title',''),d['cta'].get('text','')])
    return [x for x in o if isinstance(x,str) and x]
BARE_PATH_IN_BODY=re.compile(r'/(?:[a-z][a-z0-9_]*)(?:/[a-z0-9_.-]*)*/')
def bare_site_path(s):
    t=re.sub(r'\[([^\]]*)\]\([^)]+\)',r'\1',s)
    t=re.sub(r'https?://\\S+','',t)
    return bool(BARE_PATH_IN_BODY.search(t))
D={f[:-5]:json.load(open(os.path.join(C,f),encoding='utf-8')) for f in sorted(os.listdir(C)) if f.endswith('.json')}
where=collections.defaultdict(set)
for s,d in D.items():
    for t in texts(d):
        for x in split(t): where[x].add(s)
bad=0
for s in (sys.argv[1:] or D):
    d=D[s];e=[];T=texts(d);S=[x for t in T for x in split(t)]
    u=set(S);n=sum(map(len,set(T)))
    min_unique = SEO_LAYOUT_MIN_UNIQUE_BODY_CHARS if d.get('seo_layout_v1') else MIN_UNIQUE_BODY_CHARS
    if n<min_unique: e.append('мало уникального текста: %d знаков (мин. %d)'%(n,min_unique))
    rep=len(S)-len(u)
    if rep: e.append('повторов предложений внутри страницы: %d'%rep)
    sh=[x for x in u if len(where[x])>2]
    if len(sh)>2: e.append('общих предложений с 2+ страницами: %d, напр. «%s»'%(len(sh),sh[0][:90]))
    full=json.dumps({k:v for k,v in d.items() if k not in('sources',)},ensure_ascii=False)
    b=[w for w in BAD if w in full.replace(d.get('h1','\0'),'').replace(d.get('title','\0'),'')]
    if b: e.append('запрещённые обороты: '+', '.join(b))
    if re.search(r'20\d\d-\d\d-\d\d',' '.join(T)): e.append('дата в машинном виде')
    raw=body_raw_strings(d)
    if any('22.12.2026' in x for x in raw): e.append('дата 22.12.2026 в тексте страницы (только checked в sources)')
    if any(bare_site_path(x) for x in raw): e.append('адрес /.../ вне markdown-ссылки')
    for x in raw:
        for m in re.finditer(r'\[([^\]]+)\]\(([^)]+)\)', x):
            lab, url = m.group(1), m.group(2)
            if re.search(r'консультантплюс', lab, re.I) and 'consultant.ru' not in url.lower():
                e.append('подпись «КонсультантПлюс» не ведёт на consultant.ru: %s'%lab[:40])
                break
        else:
            continue
        break
    e.extend(_meta_no_markdown(d))
    for src in d.get('sources',[]):
        u=src.get('url','')
        for ge in _check_gk_url(src.get('title',''),u):
            e.append(ge);break
        else:
            continue
        break
    for x in raw:
        for m in re.finditer(r'\[([^\]]+)\]\(([^)]+)\)', x):
            for ge in _check_gk_url(m.group(1),m.group(2)):
                e.append(ge);break
        else:
            continue
        break
    for src in d.get('sources',[]):
        u=src.get('url','')
        if re.search(r'consultant\\.ru/document/cons_doc_LAW_64629/?$',u.rstrip('/')) or u.rstrip('/')=='https://www.consultant.ru/document/cons_doc_LAW_64629':
            title=(src.get('title') or '').lower()
            if re.search(r'ч\.\s*4|часть\s*4|1477|1515|товарн',title):
                continue
            e.append('источник ГК РФ без ссылки на конкретную статью')
            break
    if len(d.get('sources',[]))<2 or any(re.match(r'https?://[^/]+/?$',x.get('url','')) for x in d.get('sources',[])): e.append('источник ведёт на главную страницу ведомства или источников меньше двух')
    seo_layout = bool(d.get('seo_layout_v1'))
    faq_lo, faq_hi = (6, 10) if seo_layout else (4, 6)
    if not faq_lo<=len(d.get('faq',[]))<=faq_hi: e.append('FAQ не %d–%d'%(faq_lo,faq_hi))
    if len(d.get('faq',[])) and any(len(f['a'])<80 for f in d['faq']): e.append('короткий ответ в FAQ')
    for sec in d.get('sections',[]):
        k=sum(len(x) for bl in sec['blocks'] for x in [json.dumps(bl,ensure_ascii=False)])
        if k<600: e.append('пустоватый раздел «%s»'%sec['h2'][:50])
    if e: bad+=1; print('FAIL',s); [print('   -',x) for x in e]
    else: print('OK',s,n)
print('итог: %d из %d не прошли'%(bad,len(sys.argv[1:] or D)));sys.exit(1 if bad else 0)
