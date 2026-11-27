package kendro.kpu.cilacap.doku.data.local

import android.content.Context
import android.provider.Settings
import androidx.datastore.preferences.core.edit
import androidx.datastore.preferences.core.stringPreferencesKey
import androidx.datastore.preferences.preferencesDataStore
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.flow.map

private val Context.dataStore by preferencesDataStore(name = "doku_session")

class SessionManager(private val context: Context) {
    companion object {
        private val KEY_TOKEN = stringPreferencesKey("auth_token")
        private val KEY_NAMA = stringPreferencesKey("user_nama")
        private val KEY_USERNAME = stringPreferencesKey("user_username")
        private val KEY_UNIT = stringPreferencesKey("user_unit")
        private val KEY_LEVEL = stringPreferencesKey("user_level")
        private val KEY_PEGAWAI_ID = stringPreferencesKey("pegawai_id")
    }

    val tokenFlow: Flow<String?> = context.dataStore.data.map { it[KEY_TOKEN] }
    val userNameFlow: Flow<String?> = context.dataStore.data.map { it[KEY_NAMA] }
    val unitFlow: Flow<String?> = context.dataStore.data.map { it[KEY_UNIT] }

    suspend fun getToken(): String? = context.dataStore.data.map { it[KEY_TOKEN] }.first()

    suspend fun saveSession(
        token: String,
        nama: String,
        username: String,
        unitKerja: String?,
        level: String?,
        pegawaiId: Int?
    ) {
        context.dataStore.edit { prefs ->
            prefs[KEY_TOKEN] = token
            prefs[KEY_NAMA] = nama
            prefs[KEY_USERNAME] = username
            prefs[KEY_UNIT] = unitKerja ?: ""
            prefs[KEY_LEVEL] = level ?: ""
            prefs[KEY_PEGAWAI_ID] = pegawaiId?.toString() ?: ""
        }
    }

    suspend fun clearSession() {
        context.dataStore.edit { it.clear() }
    }

    fun getDeviceId(): String {
        return Settings.Secure.getString(context.contentResolver, Settings.Secure.ANDROID_ID)
            ?: "unknown-android-device"
    }
}
