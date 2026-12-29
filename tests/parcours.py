import urllib.request as u,urllib.parse,http.cookiejar,re,html
s=u.build_opener(u.ProxyHandler({}),u.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def call(path,data=None,code=200):
 try:r=s.open("http://127.0.0.1:8123"+path,None if data is None else urllib.parse.urlencode(data).encode())
 except u.HTTPError as error:r=error
 r.status_code=r.code;r.text=r.read().decode()
 print(path,r.status_code)
 if r.status_code!=code:print(html.unescape(re.search('<title>(.*?)</title>',r.text,re.S)[1])[:450])
 assert r.code==code
 return r.text
from datetime import date,timedelta
def submit(path,fields,code=200,prefix='form'):
 page=call(path)
 fields['_token']=re.search(r'name="[^"]+\[_token\]"[^>]*value="([^"]+)"',page)[1]
 return call(path,{prefix+'['+k+']':v for k,v in fields.items()},code)
def action(page,path):
 token=re.search('action="'+path+r'"[^>]*>\s*<input[^>]+value="([^"]+)"',page)[1]
 return call(path,{'_token':token})
assert 'ThinkPad' in call('/materiels?categorie=1&etat=en_service&q=T14')
assert 'Aucun matériel' in call('/materiels?categorie=2&etat=en_service&q=T14')
assert 'Sony' in call('/emprunts/retards')
call('/emprunts/2/retour',{},403)
call('/materiels/1/supprimer',{},403)
call('/materiels/1/supprimer',None,405)
assert 'Suppression impossible' in action(call('/materiels/1'),'/materiels/1/supprimer')
today=date.today()
loan=dict(materiel=1,emprunteur=1,dateEmprunt=today,dateRetourPrevue=today)
path='/emprunts/nouveau'
assert 'après le début' in submit(path,loan,422)
loan['dateRetourPrevue']=today+timedelta(days=2)
for i in [2,3,4]:
 assert 'non opérationnel' in submit(path,dict(loan,materiel=i),422)
page=submit(path,loan)
assert 'Emprunt enregistré' in page
assert 'non opérationnel' in submit(path,loan,422)
assert 'Retour enregistré' in action(page,re.search('action="(/emprunts/[0-9]+/retour)"',page)[1])
item=dict(reference='TEST-01',nom='Tablette',categorie=1,valeur='123,50',etat='en_service')
page=submit('/materiels/nouveau',item,200,'materiel')
link=re.search('action="(/materiels/[0-9]+)/supprimer"',page)[1]
assert 'Modifié' in submit(link+'/modifier',dict(item,nom='Modifié'),200,'materiel')
assert 'Matériel supprimé' in action(page,link+'/supprimer')
submit('/categories',dict(libelle='ab'),422)
submit('/emprunteurs',dict(nom='Test',prenom='Bob',email='incorrect'),422)
print('OK')
