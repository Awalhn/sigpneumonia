# Workspace Rules — SIG Pneumonia

## MVC Architecture Rules (Fat Model, Thin Controller)
1. **Model**:
   - Selalu tempatkan logika data, rumus kalkulasi, query kustom (static methods / query scopes), dan relasi Eloquent di dalam **Model**.
   - Sediakan *accessor attributes* dan helper methods pada Model jika ada kalkulasi nilai per record.
2. **Controller**:
   - Jaga Controller agar tetap tipis (*Thin Controller*).
   - Controller hanya bertindak sebagai jembatan/koordinator yang memanggil metode dari Model dan meneruskan hasilnya ke View/Response.
3. **Komentar Penanda (`//`)**:
   - Selalu sertakan komentar penanda (`//`) yang jelas dan komunikatif pada setiap fungsi, rumus, dan bagian penting di Model, Controller, maupun View.
