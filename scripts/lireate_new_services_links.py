#!/usr/bin/env python3
"""Проверка URL в data/new-service-pages/content/*.json. Usage: links.py [slug ...]"""
import json,os,re,sys,urllib.request
C=os.path.join(os.getcwd(),'data/new-service-pages/content')
FORBIDDEN=[
    'rospatent.gov.ru/ru/projects/registry',
    'fips.ru/ru/trademarks/services/',
    'wipo.int/classifications/nice/nclpub/ru/fr/',
    'consultant.ru/document/cons_doc_LAW_82507',
    'docs.ozon.ru/global/brands/',
]
GK_BARE=re.compile(r'consultant\.ru/document/cons_doc_LAW_64629/?$',re.I)
URL_RE=re.compile(r'https?://[^\s\)\]"\'<>]+')
def urls_in_obj(d):
    o=[]
    def walk(x):
        if isinstance(x,str): o.extend(URL_RE.findall(x))
        elif isinstance(x,dict): [walk(v) for v in x.values()]
        elif isinstance(x,list): [walk(i) for i in x]
    walk(d)
    return o
def head_ok(url,timeout=25):
    try:
        req=urllib.request.Request(url,method='HEAD',headers={'User-Agent':'LireateQuality/1.0'})
        with urllib.request.urlopen(req,timeout=timeout) as r:
            return 200<=r.status<400
    except urllib.error.HTTPError as e:
        if e.code in (301,302,303,307,308):
            loc=e.headers.get('Location')
            if loc and loc.startswith('http'): return head_ok(loc,timeout)
        return e.code in (200,301,302)
    except Exception:
        try:
            req=urllib.request.Request(url,headers={'User-Agent':'LireateQuality/1.0'})
            with urllib.request.urlopen(req,timeout=timeout) as r:
                return 200<=r.getcode()<400
        except Exception:
            return False
bad=0
files=sorted(f for f in os.listdir(C) if f.endswith('.json'))
slugs=sys.argv[1:] or [f[:-5] for f in files]
for s in slugs:
    p=os.path.join(C,s+'.json')
    if not os.path.isfile(p): print('NOFILE',s); bad+=1; continue
    d=json.load(open(p,encoding='utf-8'))
    e=[]; u=urls_in_obj(d)
    for url in u:
        ul=url.rstrip('/').lower()
        for f in FORBIDDEN:
            if f in ul: e.append('запрещённый URL: '+url); break
        if GK_BARE.search(ul.replace('https://www.','').replace('http://www.','')):
            e.append('ГК РФ без статьи: '+url)
    # выборочная проверка доступности внешних ссылок (только sources)
    for src in d.get('sources',[]):
        url=src.get('url','')
        if not url.startswith('http'): continue
        if '/mktu' in url: continue
        if not head_ok(url):
            if 'fips.ru' in url or 'rospatent.gov.ru' in url:
                pass  # из облака часто 403; пользователь проверяет вручную
            else:
                e.append('источник не открывается по HTTP: '+url)
    if e: bad+=1; print('FAIL',s); [print('   -',x) for x in e]
    else: print('OK',s,len(u),'urls')
print('итог: %d из %d не прошли'%(bad,len(slugs)));sys.exit(1 if bad else 0)