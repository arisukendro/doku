package kendro.kpu.cilacap.doku.ui.screens

import android.os.Build
import androidx.compose.foundation.layout.*
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Lock
import androidx.compose.material.icons.filled.Person
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.unit.dp
import com.google.firebase.FirebaseApp
import com.google.firebase.messaging.FirebaseMessaging
import kendro.kpu.cilacap.doku.DokuApplication
import kendro.kpu.cilacap.doku.data.remote.FcmRegisterRequest
import kendro.kpu.cilacap.doku.data.remote.LoginRequest
import kotlinx.coroutines.launch

@Composable
fun LoginScreen(onLoginSuccess: () -> Unit) {
    val context = LocalContext.current
    val app = context.applicationContext as DokuApplication
    val scope = rememberCoroutineScope()

    var username by remember { mutableStateOf("") }
    var password by remember { mutableStateOf("") }
    var loading by remember { mutableStateOf(false) }
    var errorMsg by remember { mutableStateOf<String?>(null) }

    Column(
        modifier = Modifier
            .fillMaxSize()
            .padding(24.dp),
        verticalArrangement = Arrangement.Center,
        horizontalAlignment = Alignment.CenterHorizontally
    ) {
        Text(
            text = "DOKU KPU Cilacap",
            style = MaterialTheme.typography.headlineMedium,
            fontWeight = FontWeight.Bold,
            color = MaterialTheme.colorScheme.primary
        )
        Text(
            text = "Aplikasi Pegawai Native Android",
            style = MaterialTheme.typography.bodyMedium,
            color = MaterialTheme.colorScheme.onSurfaceVariant
        )
        Spacer(modifier = Modifier.height(28.dp))

        OutlinedTextField(
            value = username,
            onValueChange = { username = it },
            label = { Text("Username") },
            leadingIcon = { Icon(Icons.Default.Person, contentDescription = null) },
            singleLine = true,
            modifier = Modifier.fillMaxWidth()
        )
        Spacer(modifier = Modifier.height(12.dp))

        OutlinedTextField(
            value = password,
            onValueChange = { password = it },
            label = { Text("Password") },
            leadingIcon = { Icon(Icons.Default.Lock, contentDescription = null) },
            visualTransformation = PasswordVisualTransformation(),
            singleLine = true,
            modifier = Modifier.fillMaxWidth()
        )

        if (errorMsg != null) {
            Spacer(modifier = Modifier.height(12.dp))
            Text(
                text = errorMsg!!,
                color = MaterialTheme.colorScheme.error,
                style = MaterialTheme.typography.bodySmall
            )
        }

        Spacer(modifier = Modifier.height(20.dp))
        Button(
            onClick = {
                if (username.isBlank() || password.isBlank()) {
                    errorMsg = "Username dan password wajib diisi."
                    return@Button
                }
                loading = true
                errorMsg = null
                scope.launch {
                    try {
                        val deviceId = app.sessionManager.getDeviceId()
                        val deviceName = "${Build.MANUFACTURER} ${Build.MODEL}"
                        val res = app.apiService.login(
                            LoginRequest(
                                username = username.trim(),
                                password = password,
                                deviceId = deviceId,
                                deviceName = deviceName
                            )
                        )
                        if (res.status == "success" && res.data != null) {
                            val u = res.data.user
                            app.sessionManager.saveSession(
                                token = res.data.token,
                                nama = u.nama,
                                username = u.username,
                                unitKerja = u.unitKerja,
                                level = u.level,
                                pegawaiId = u.pegawaiId
                            )
                            // Register FCM token if Firebase is configured
                            if (FirebaseApp.getApps(context).isNotEmpty()) {
                                FirebaseMessaging.getInstance().token.addOnSuccessListener { fcmToken ->
                                    scope.launch {
                                        runCatching {
                                            app.apiService.registerFcm(
                                                FcmRegisterRequest(fcmToken = fcmToken, deviceId = deviceId)
                                            )
                                        }
                                    }
                                }
                            }
                            onLoginSuccess()
                        } else {
                            errorMsg = res.message ?: "Login gagal."
                        }
                    } catch (e: Exception) {
                        errorMsg = "Gagal terhubung ke server: ${e.localizedMessage}"
                    } finally {
                        loading = false
                    }
                }
            },
            enabled = !loading,
            modifier = Modifier
                .fillMaxWidth()
                .height(48.dp)
        ) {
            if (loading) {
                CircularProgressIndicator(
                    modifier = Modifier.size(20.dp),
                    color = MaterialTheme.colorScheme.onPrimary,
                    strokeWidth = 2.dp
                )
            } else {
                Text("Masuk")
            }
        }
    }
}
