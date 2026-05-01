A 4. pontban szereplő szűrés és rendezés követelményt úgy értelmeztem, hogy a felhasználónak több dimenzió mentén kell tudni szűrni (email, név, státusz), valamint több mező szerint rendezni (email, név, dátum). Emiatt a megoldást request-alapú GET paraméterekre építettem, hogy URL-ből is reprodukálható legyen az állapot.

A rendezésnél irány (asc/desc) támogatást is beépítettem, hogy a felhasználói élmény teljesebb legyen, külön nyilakkal a UI-ban.

A fejlesztés során PHPStorm AI Assistant-et használtam refaktorálásra és hibajavításra, mert gyorsan segített strukturális problémák (namespace, closure scope) felismerésében. 
ChatGPT-t elsősorban UI/UX és CSS fejlesztésre használtam, ahol gyorsan tudtam iterálni a kinézeten.

A SAPI API ismeretlen részeinél a SalesAutopilot chatrobotját használtam, főként az authentication és token generálás pontos működésének tisztázására.

Ahol az AI segített, ott főként gyorsabb volt a megoldás megtalálása és a best practice irányok felismerése. Viszont több esetben (pl. static closure hibák) manuálisan kellett korrigálnom a javasolt megoldásokat.

Ha újrakezdeném a projektet, már az elején külön Service + API layer struktúrát alakítanék ki, és hamarabb bevezetnék egy egységes response/error handling réteget is.

Összességében az AI eszközök gyorsították a fejlesztést, de a végső architekturális döntéseket nekem kellett meghozni.