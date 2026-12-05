# Exemple Statisfy

Exemplu minimal, fără dependențe, care consumă API-ul public Statisfy.

## Rulare

```bash
php examples/statisfy-top.php
```

## Ce face

- Apelează endpoint-ul public: `GET https://statisfy.ro/api/v1/rankings?period=luna&per_page=10`
- Afișează top 10 site-uri pentru ultima lună (poziție, nume, domeniu, vizualizări).

## Note

- Documentația API: https://statisfy.ro/documentatie
- Datele publice respectă opțiunea de statistici private a fiecărui site: când statisticile sunt private, API-ul nu expune cifrele de trafic.
- Rată limită: 60 de cereri/minut. Răspunsurile sunt JSON, cu CORS permis (`Access-Control-Allow-Origin: *`).
