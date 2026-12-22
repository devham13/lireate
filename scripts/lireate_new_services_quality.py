#!/usr/bin/env python3
"""Quality gate for data/new-service-pages/content/*.json. Usage: quality.py [slug ...]"""
import json,re,sys,os,collections
R=os.path.join(os.getcwd(),'data/new-service-pages');C=os.path.join(R,'content')
plan=json.load(open(os.path.join(R,'plan.json'),encoding='utf-8'))
plan=plan if isinstance(plan,list) else plan.get('pages',plan)
ALL_SLUGS=set()
for p in plan:
    s=p.get('slug') or (p.get('url') or '').rstrip('/').split('/')[-1]
    if s: ALL_SLUGS.add(s)
# Объединение BAD group-c + new-services-plan (юридические и шаблонные обороты)
BAD=[
    'Показать ','Выделить совпадение','Тема страницы','материалы сверены','По услуге «',
    'В разделе «','в блоке «','опираемся на практику','Напоминаем:','бриф','LIREATE','гарантируем','№ 1','уникальный подход',
    'Ниже — практические шаги','» по теме','Раздел «','по теме отбора имени','findtz и Лирейт','Какие сведения собрать (',
    'Практический совет по запросу','расширения свидетельства','расширение свидетельства',
    'в том же регионе с той же организационно-правовой формой','свободно в регионе','Дополнительно по теме',
    'окно для возражен','https://…','экспертиза может попросить убрать','приостановит рассмотрение','приостановить движение дела',
    'дополнять перечень по правилам ведомства','расширением перечня, если процедура позволяет',
    'регистрируют в Роспатенте при необходимости','patent-attorneys/registry',
]
MARKER=re.compile(r'\[[a-z0-9_]+ · [\d.]+\]\s*',re.I)
LATIN_SLUG_IN_TEXT=re.compile(r'\b[a-z][a-z0-9]*(?:_[a-z0-9_]+)+\b')
PAREN_LATIN=re.compile(r'\([a-z][a-z0-9_]{2,}\)')
GK_BARE=re.compile(r'consultant\.ru/document/cons_doc_LAW_64629/?$',re.I)
def demark(t):
    if not t: return t
    return MARKER.sub('',t)
def split(t):
    t=demark(t)
    return [x.strip() for x in re.split(r'(?<=[.!?])\s+',t) if len(x.strip())>45]
def texts(d):
    o=[d.get('lead',''),d.get('answer',{}).get('text','')]
    for s in d.get('sections',[]):
        for b in s.get('blocks',[]):
            if b.get('type')=='h3': continue
            if b.get('text'): o.append(b['text'])
            for i in b.get('items',[]): o.append(i if isinstance(i,str) else i.get('title','')+'. '+i.get('text',''))
            for r in b.get('rows',[]): o.append(' | '.join(map(str,r)))
    for f in d.get('faq',[]): o.append(f.get('a',''))
    return [re.sub(r'\[([^\]]+)\]\([^)]+\)',r'\1',demark(x)) for x in o if x]
def body_raw_strings(d):
    o=[d.get('lead',''),d.get('description',''),d.get('answer',{}).get('text','')]
    o.extend(d.get('hero_points') or [])
    for s in d.get('sections',[]):
        o.append(s.get('h2',''))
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
    t=re.sub(r'https?://\S+','',t)
    return bool(BARE_PATH_IN_BODY.search(t))
def hero_truncated(point):
    if MARKER.search(point): return True
    if re.search(r'\[[a-z0-9_]+ ·', point): return True
    p=point.strip()
    if len(p)<18: return True
    if len(p)<42 and not re.search(r'[.!?…»:]$', p) and re.search(r'(?<!\S)[\wа-яА-ЯёЁ]{1,4}$', p): return True
    return False
D={f[:-5]:json.load(open(os.path.join(C,f),encoding='utf-8')) for f in sorted(os.listdir(C)) if f.endswith('.json')}
where=collections.defaultdict(set)
for s,d in D.items():
    for t in texts(d):
        for x in split(t):
            where[x].add(s)
bad=0
for s in (sys.argv[1:] or D):
    d=D[s];e=[];T=texts(d);S=[x for t in T for x in split(t)]
    u=set(S);n=sum(map(len,set(T)))
    if n<4200: e.append('мало уникального текста: %d знаков'%n)
    rep=len(S)-len(u)
    if rep: e.append('повторов предложений внутри страницы (после снятия меток): %d'%rep)
    sh=[x for x in u if len(where[x])>2]
    if len(sh)>2: e.append('общих предложений с 3+ страницами: %d, напр. «%s»'%(len(sh),sh[0][:90]))
    raw=body_raw_strings(d)
    raw_join='\n'.join(raw)
    full=json.dumps({k:v for k,v in d.items() if k!='sources'},ensure_ascii=False)
    scan_blob=raw_join.replace(d.get('h1','\0'),'').replace(d.get('title','\0'),'')+full
    if MARKER.search(raw_join): e.append('метки вида [slug · число] в тексте страницы')
    if d.get('slug') and re.search(r'\b'+re.escape(d['slug'])+r'\b',raw_join): e.append('slug страницы в видимом тексте')
    for m in LATIN_SLUG_IN_TEXT.findall(demark(raw_join)):
        if m in ALL_SLUGS and m!=d.get('slug'): e.append('другой slug в тексте: '+m); break
    if PAREN_LATIN.search(raw_join): e.append('латинское служебное имя в скобках в тексте')
    hit=[w for w in BAD if w in scan_blob]
    if hit: e.append('запрещённые/шаблонные обороты: '+', '.join(hit[:3]))
    for hp in d.get('hero_points') or []:
        if hero_truncated(hp): e.append('обрезанный или служебный тезис hero: «%s»'%hp[:60]); break
    if re.search(r'20\d\d-\d\d-\d\d',' '.join(raw)): e.append('дата в машинном виде в тексте')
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
    for src in d.get('sources',[]):
        u=src.get('url','').rstrip('/')
        if GK_BARE.search(u.replace('https://www.','').replace('http://www.','')) or u.rstrip('/')=='https://www.consultant.ru/document/cons_doc_LAW_64629':
            e.append('источник ГК РФ без ссылки на конкретную статью')
            break
    if len(d.get('sources',[]))<2 or any(re.match(r'https?://[^/]+/?$',x.get('url','')) for x in d.get('sources',[])): e.append('источник ведёт на главную страницу ведомства или источников меньше двух')
    if not 4<=len(d.get('faq',[]))<=6: e.append('FAQ не 4–6')
    if len(d.get('faq',[])) and any(len(f['a'])<80 for f in d['faq']): e.append('короткий ответ в FAQ')
    for sec in d.get('sections',[]):
        k=sum(len(x) for bl in sec['blocks'] for x in [json.dumps(bl,ensure_ascii=False)])
        if k<600: e.append('пустоватый раздел «%s»'%sec['h2'][:50])
    cross=[x for x in u if len(where.get(x,()))>=2 and x in {y for t2 in T for y in split(t2)}]
    if len([x for x in cross if len(where[x])>=2])>8:
        e.append('слишком много предложений, совпадающих с другими страницами (после снятия меток)')
    if e: bad+=1; print('FAIL',s); [print('   -',x) for x in e]
    else: print('OK',s,n)
print('итог: %d из %d не прошли'%(bad,len(sys.argv[1:] or D)));sys.exit(1 if bad else 0)