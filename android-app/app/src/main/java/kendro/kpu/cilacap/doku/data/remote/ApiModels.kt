package kendro.kpu.cilacap.doku.data.remote

import com.google.gson.annotations.SerializedName

data class ApiResponse<T>(
    val status: String,
    val message: String? = null,
    val data: T? = null
)

data class LoginRequest(
    val username: String,
    val password: String,
    @SerializedName("device_id") val deviceId: String,
    @SerializedName("device_name") val deviceName: String
)

data class LoginData(
    val token: String,
    @SerializedName("expires_at") val expiresAt: String?,
    val user: UserDto
)

data class UserDto(
    @SerializedName("user_id") val userId: Int,
    val username: String,
    val level: String?,
    @SerializedName("pegawai_id") val pegawaiId: Int?,
    val nama: String,
    val nip: String?,
    @SerializedName("unit_kerja") val unitKerja: String?,
    @SerializedName("jabatan_level") val jabatanLevel: Int?,
    @SerializedName("foto_url") val fotoUrl: String?
)

data class FcmRegisterRequest(
    @SerializedName("fcm_token") val fcmToken: String,
    @SerializedName("device_id") val deviceId: String
)

data class NotifListData(
    val items: List<NotifItem>,
    @SerializedName("unread_count") val unreadCount: Int,
    val page: Int,
    @SerializedName("has_more") val hasMore: Boolean
)

data class NotifItem(
    val id: Int,
    val judul: String,
    val pesan: String,
    @SerializedName("open_url") val openUrl: String?,
    @SerializedName("read_at") val readAt: String?,
    @SerializedName("created_at") val createdAt: String
)

data class AbsensiStatusData(
    val tanggal: String,
    @SerializedName("sudah_masuk") val sudahMasuk: Boolean,
    @SerializedName("jam_masuk") val jamMasuk: String?,
    @SerializedName("sudah_pulang") val sudahPulang: Boolean,
    @SerializedName("jam_pulang") val jamPulang: String?,
    @SerializedName("device_status") val deviceStatus: String,
    @SerializedName("mode_lokasi") val modeLokasi: String,
    @SerializedName("is_wfa_today") val isWfaToday: Boolean,
    @SerializedName("unit_kerja") val unitKerja: UnitKerjaDto?
)

data class UnitKerjaDto(
    val nama: String,
    val latitude: Double?,
    val longitude: Double?,
    val radius: Int
)

data class AbsensiSubmitRequest(
    val tipe: String,
    val lat: Double,
    val lng: Double,
    @SerializedName("device_id") val deviceId: String,
    val foto: String?,
    @SerializedName("is_android_app") val isAndroidApp: Boolean = true
)

data class DeviceRegisterRequest(
    @SerializedName("device_id") val deviceId: String,
    @SerializedName("user_agent") val userAgent: String,
    val platform: String = "Android",
    val browser: String = "DokuNative",
    @SerializedName("device_memory") val deviceMemory: Int = 0,
    @SerializedName("cpu_core") val cpuCore: Int = 0,
    @SerializedName("touch_points") val touchPoints: Int = 5,
    @SerializedName("screen_width") val screenWidth: Int = 1080,
    @SerializedName("screen_height") val screenHeight: Int = 2400
)

data class AbsensiRiwayatData(
    val bulan: String,
    val items: List<AbsensiRiwayatItem>
)

data class AbsensiRiwayatItem(
    val tanggal: String,
    @SerializedName("jam_masuk") val jamMasuk: String?,
    @SerializedName("jam_pulang") val jamPulang: String?,
    @SerializedName("status_masuk") val statusMasuk: String?,
    @SerializedName("jarak_masuk") val jarakMasuk: Int?
)

data class CutiListData(
    @SerializedName("sisa_cuti") val sisaCuti: Map<String, Any>?,
    val items: List<CutiItem>
)

data class CutiItem(
    val id: Int,
    @SerializedName("jenis_cuti") val jenisCuti: String?,
    @SerializedName("tanggal_mulai") val tanggalMulai: String,
    @SerializedName("tanggal_selesai") val tanggalSelesai: String,
    @SerializedName("lama_cuti") val lamaCuti: Int,
    @SerializedName("alasan_cuti") val alasanCuti: String?,
    val status: String
)

data class CutiJenisItem(
    val id: Int,
    val nama: String
)

data class CutiStoreRequest(
    @SerializedName("jenis_cuti_id") val jenisCutiId: Int,
    @SerializedName("tanggal_mulai") val tanggalMulai: String,
    @SerializedName("tanggal_selesai") val tanggalSelesai: String,
    @SerializedName("alasan_cuti") val alasanCuti: String,
    @SerializedName("alamat_selama_cuti") val alamatSelamaCuti: String,
    @SerializedName("no_hp") val noHp: String
)

data class CutiApprovalItem(
    val id: Int,
    @SerializedName("cuti_id") val cutiId: Int,
    @SerializedName("nama_pemohon") val namaPemohon: String?,
    @SerializedName("jenis_cuti") val jenisCuti: String?,
    @SerializedName("tanggal_mulai") val tanggalMulai: String?,
    @SerializedName("tanggal_selesai") val tanggalSelesai: String?,
    @SerializedName("lama_cuti") val lamaCuti: Int?,
    @SerializedName("alasan_cuti") val alasanCuti: String?,
    val status: String
)

data class CutiApprovalActionRequest(
    val status: String,
    val keterangan: String = ""
)

data class SuratMasukItem(
    val id: Int,
    @SerializedName("no_agenda") val noAgenda: String?,
    val pengirim: String?,
    val perihal: String?,
    @SerializedName("nomor_surat") val nomorSurat: String?,
    @SerializedName("tanggal_diterima") val tanggalDiterima: String?,
    @SerializedName("sifat_surat") val sifatSurat: String?
)

data class SuratDetailData(
    val surat: SuratMasukItem,
    val disposisi: List<DisposisiItem>
)

data class DisposisiItem(
    val id: Int,
    @SerializedName("surat_masuk_id") val suratMasukId: Int,
    val perihal: String?,
    @SerializedName("nomor_surat") val nomorSurat: String?,
    @SerializedName("dari_nama") val dariNama: String?,
    @SerializedName("ke_nama") val keNama: String?,
    val catatan: String?,
    @SerializedName("status_baca") val statusBaca: String?,
    @SerializedName("created_at") val createdAt: String?
)

data class DisposisiTujuanItem(
    val id: Int,
    val nama: String?,
    val username: String?
)

data class KirimDisposisiRequest(
    @SerializedName("surat_masuk_id") val suratMasukId: Int,
    @SerializedName("ke_user_id") val keUserId: List<Int>,
    val catatan: String
)

data class AgendaItem(
    val id: Int,
    val judul: String,
    val tanggal: String,
    val tags: String?,
    val catatan: String?
)

data class JadwalPiketData(
    val bulan: String,
    val items: List<JadwalPiketItem>
)

data class JadwalPiketItem(
    val id: Int,
    val tanggal: String,
    @SerializedName("jenis_piket") val jenisPiket: String?,
    @SerializedName("shift_key") val shiftKey: String?,
    @SerializedName("nama_pegawai") val namaPegawai: String?,
    val keterangan: String?
)
