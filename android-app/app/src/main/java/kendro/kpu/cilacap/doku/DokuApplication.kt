package kendro.kpu.cilacap.doku

import android.app.Application
import kendro.kpu.cilacap.doku.data.local.SessionManager
import kendro.kpu.cilacap.doku.data.remote.ApiService
import kendro.kpu.cilacap.doku.data.remote.RetrofitClient
import kendro.kpu.cilacap.doku.service.DokuFirebaseMessagingService

class DokuApplication : Application() {
    lateinit var sessionManager: SessionManager
        private set
    lateinit var apiService: ApiService
        private set

    override fun onCreate() {
        super.onCreate()
        sessionManager = SessionManager(this)
        apiService = RetrofitClient.create(sessionManager)
        DokuFirebaseMessagingService.ensureChannel(this)
    }
}
