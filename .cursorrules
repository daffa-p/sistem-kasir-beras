# Project Context & Engineering Rules (CLAUDE.md / .cursorrules)
## 1. Prinsip Desain (S.O.L.I.D.)
- SRP: Satu class hanya memiliki satu tanggung jawab. Pisahkan logika bisnis,
tampilan (View), dan persistensi.
- OCP: Gunakan abstract class atau interface untuk perilaku yang bervariasi;
hindari if-else bertingkat dengan instanceof.
- LSP & ISP: Subclass harus dapat menggantikan superclass tanpa merusak
kontrak; buat interface yang spesifik dan ramping.
- DIP: High-level module harus bergantung pada abstraksi (interface), bukan
class konkret.
## 2. Pola Arsitektur (MVC)
- Pisahkan kode ke dalam tiga komponen tegas: Model (data & aturan domain),
View (tampilan konsol/UI),
dan Controller (pengatur aliran data antara Model dan View).
## 3. Disiplin Clean Code & Defensive Programming
- Naming: Gunakan kata benda untuk variabel/class dan kata kerja untuk method
dengan gaya camelCase/PascalCase yang konsisten.
- Function: Maksimal 10-15 baris per method dan hanya melakukan satu hal.
- Comments: Jangan tulis noise comments atau journal comments.
- Defensive & Security: Validasi seluruh input parameter menggunakan guard
clauses/exceptions.
Jangan pernah menaruh kredensial/API key secara hardcoded di dalam kode
sumber.
## 4. Alur Kerja Agen
- Selalu baca PRD.md dan todo.md sebelum menulis kode.
- Gunakan siklus Explore -> Plan -> Implement -> Verify untuk satu task pada
satu waktu.