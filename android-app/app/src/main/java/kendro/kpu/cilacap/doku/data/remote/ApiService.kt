package kendro.kpu.cilacap.doku.data.remote

import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.POST
import retrofit2.http.Path
import retrofit2.http.Query

interface ApiService {
    @POST("api/v1/auth/login")
    suspend fun login(@Body body: LoginRequest): ApiResponse<LoginData>

    @POST("api/v1/auth/logout")
    suspend fun logout(): ApiResponse<Unit>

    @GET("api/v1/auth/me")
    suspend fun me(): ApiResponse<UserDto>

    @POST("api/v1/fcm/register")
    suspend fun registerFcm(@Body body: FcmRegisterRequest): ApiResponse<Unit>

    // Notifikasi
    @GET("api/v1/notifikasi")
    suspend fun getNotifikasi(
        @Query("filter") filter: String? = null,
        @Query("page") page: Int = 1
    ): ApiResponse<NotifListData>

    @POST("api/v1/notifikasi/{id}/read")
    suspend fun markNotifRead(@Path("id") id: Int): ApiResponse<Unit>

    @POST("api/v1/notifikasi/read-all")
    suspend fun markAllNotifRead(): ApiResponse<Unit>

    // Absensi
    @GET("api/v1/absensi/status")
    suspend fun getAbsensiStatus(@Query("device_id") deviceId: String): ApiResponse<AbsensiStatusData>

    @POST("api/v1/absensi/submit")
    suspend fun submitAbsensi(@Body body: AbsensiSubmitRequest): ApiResponse<Map<String, Any>>

    @POST("api/v1/device/register")
    suspend fun registerDevice(@Body body: DeviceRegisterRequest): ApiResponse<Unit>

    @GET("api/v1/absensi/riwayat")
    suspend fun getAbsensiRiwayat(@Query("bulan") bulan: String? = null): ApiResponse<AbsensiRiwayatData>

    // Cuti
    @GET("api/v1/cuti")
    suspend fun getCuti(): ApiResponse<CutiListData>

    @GET("api/v1/cuti/jenis")
    suspend fun getCutiJenis(): ApiResponse<List<CutiJenisItem>>

    @POST("api/v1/cuti")
    suspend fun ajukanCuti(@Body body: CutiStoreRequest): ApiResponse<Map<String, Int>>

    @GET("api/v1/cuti/persetujuan")
    suspend fun getCutiPersetujuan(): ApiResponse<List<CutiApprovalItem>>

    @POST("api/v1/cuti/persetujuan/{id}")
    suspend fun prosesCutiPersetujuan(
        @Path("id") approvalId: Int,
        @Body body: CutiApprovalActionRequest
    ): ApiResponse<Unit>

    // Surat Masuk & Disposisi
    @GET("api/v1/surat-masuk")
    suspend fun getSuratMasuk(@Query("q") query: String? = null): ApiResponse<List<SuratMasukItem>>

    @GET("api/v1/surat-masuk/{id}")
    suspend fun getSuratDetail(@Path("id") id: Int): ApiResponse<SuratDetailData>

    @GET("api/v1/disposisi")
    suspend fun getDisposisi(): ApiResponse<List<DisposisiItem>>

    @GET("api/v1/disposisi/tujuan")
    suspend fun getDisposisiTujuan(): ApiResponse<List<DisposisiTujuanItem>>

    @POST("api/v1/disposisi/kirim")
    suspend fun kirimDisposisi(@Body body: KirimDisposisiRequest): ApiResponse<Unit>

    // Agenda & Jadwal Piket
    @GET("api/v1/agenda-kegiatan")
    suspend fun getAgenda(@Query("bulan") bulan: String? = null): ApiResponse<List<AgendaItem>>

    @GET("api/v1/jadwal-piket")
    suspend fun getJadwalPiket(
        @Query("bulan") bulan: String? = null,
        @Query("mine") mine: Int = 0
    ): ApiResponse<JadwalPiketData>
}
