package kendro.kpu.cilacap.doku.service

import android.app.NotificationChannel
import android.app.NotificationManager
import android.app.PendingIntent
import android.content.Context
import android.content.Intent
import android.os.Build
import androidx.core.app.NotificationCompat
import com.google.firebase.messaging.FirebaseMessagingService
import com.google.firebase.messaging.RemoteMessage
import kendro.kpu.cilacap.doku.MainActivity
import kendro.kpu.cilacap.doku.data.local.SessionManager
import kendro.kpu.cilacap.doku.data.remote.FcmRegisterRequest
import kendro.kpu.cilacap.doku.data.remote.RetrofitClient
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.launch

class DokuFirebaseMessagingService : FirebaseMessagingService() {

    companion object {
        const val CHANNEL_ID = "doku_notif_channel"
        const val CHANNEL_NAME = "Notifikasi DOKU"

        fun ensureChannel(context: Context) {
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
                val manager = context.getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager
                if (manager.getNotificationChannel(CHANNEL_ID) == null) {
                    val channel = NotificationChannel(
                        CHANNEL_ID,
                        CHANNEL_NAME,
                        NotificationManager.IMPORTANCE_HIGH
                    ).apply {
                        description = "Push notifikasi surat masuk, disposisi, cuti, dan absensi DOKU"
                        enableVibration(true)
                    }
                    manager.createNotificationChannel(channel)
                }
            }
        }
    }

    override fun onNewToken(token: String) {
        super.onNewToken(token)
        val session = SessionManager(applicationContext)
        CoroutineScope(Dispatchers.IO).launch {
            val authToken = session.getToken()
            if (!authToken.isNullOrBlank()) {
                runCatching {
                    RetrofitClient.create(session).registerFcm(
                        FcmRegisterRequest(fcmToken = token, deviceId = session.getDeviceId())
                    )
                }
            }
        }
    }

    override fun onMessageReceived(message: RemoteMessage) {
        super.onMessageReceived(message)
        ensureChannel(applicationContext)

        val title = message.notification?.title ?: message.data["title"] ?: "Notifikasi DOKU"
        val body = message.notification?.body ?: message.data["body"] ?: ""
        val openUrl = message.data["open_url"] ?: ""
        val notifId = message.data["notif_id"]?.toIntOrNull() ?: (System.currentTimeMillis() % 100000).toInt()

        val intent = Intent(this, MainActivity::class.java).apply {
            flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TOP
            putExtra("open_url", openUrl)
            putExtra("notif_id", notifId)
        }

        val pendingIntent = PendingIntent.getActivity(
            this,
            notifId,
            intent,
            PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        )

        val notification = NotificationCompat.Builder(this, CHANNEL_ID)
            .setSmallIcon(android.R.drawable.ic_dialog_info)
            .setContentTitle(title)
            .setContentText(body)
            .setStyle(NotificationCompat.BigTextStyle().bigText(body))
            .setPriority(NotificationCompat.PRIORITY_HIGH)
            .setAutoCancel(true)
            .setContentIntent(pendingIntent)
            .build()

        val manager = getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager
        manager.notify(notifId, notification)
    }
}
