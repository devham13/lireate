#!/usr/bin/env python3
"""Quality gate for data/new-service-pages/content/*.json. Usage: quality.py [slug ...]"""
import json,re,sys,os,collections
sys.path.insert(0,os.path.join(os.getcwd(),'scripts'))
from lireate_new_services_thresholds import MIN_UNIQUE_BODY_CHARS
R=os.path.join(os.getcwd(),'data/new-service-pages');C=os.environ.get('LIREATE_NSP_CONTENT_DIR',os.path.join(R,'content'))
plan=json.load(open(os.path.join(R,'plan.json'),encoding='utf-8'))
plan=plan if isinstance(plan,list) else plan.get('pages',plan)
ev={}
for p in plan:
    s=p.get('slug') or (p.get('url') or '').rstrip('/').split('/')[-1]
    ev[s]=p
BAD=['Показать ','Выделить совпадение','Тема страницы','материалы сверены','По услуге «','В разделе «','в блоке «','опираемся на практику','Напоминаем:','бриф','LIREATE','гарантируем','№ 1','уникальный подход',
     'Практический совет по запросу','расширения свидетельства','расширение свидетельства','в том же регионе с той же организационно-правовой формой','свободно в регионе','Дополнительно по теме']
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
    if n<MIN_UNIQUE_BODY_CHARS: e.append('мало уникального текста: %d знаков'%n)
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
    for src in d.get('sources',[]):
        u=src.get('url','')
        if u.rstrip('/') in ('https://www.consultant.ru/document/cons_doc_LAW_64629','https://www.consultant.ru/document/cons_doc_LAW_64629/'):
            title=(src.get('title') or '').lower()
            if re.search(r'ч\.\s*4|часть\s*4|1477|1515|товарн',title):
                continue
            e.append('источник ГК РФ без ссылки на конкретную статью')
            break
    if len(d.get('sources',[]))<2 or any(re.match(r'https?://[^/]+/?$',x.get('url','')) for x in d.get('sources',[])): e.append('источник ведёт на главную страницу ведомства или источников меньше двух')
    if not 4<=len(d.get('faq',[]))<=6: e.append('FAQ не 4–6')
    if len(d.get('faq',[])) and any(len(f['a'])<80 for f in d['faq']): e.append('короткий ответ в FAQ')
    for sec in d.get('sections',[]):
        k=sum(len(x) for bl in sec['blocks'] for x in [json.dumps(bl,ensure_ascii=False)])
        if k<600: e.append('пустоватый раздел «%s»'%sec['h2'][:50])
    if e: bad+=1; print('FAIL',s); [print('   -',x) for x in e]
    else: print('OK',s,n)
print('итог: %d из %d не прошли'%(bad,len(sys.argv[1:] or D)));sys.exit(1 if bad else 0)
