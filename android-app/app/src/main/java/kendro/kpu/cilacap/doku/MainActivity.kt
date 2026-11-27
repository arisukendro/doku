package kendro.kpu.cilacap.doku

import android.Manifest
import android.content.Intent
import android.content.pm.PackageManager
import android.os.Build
import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.result.contract.ActivityResultContracts
import androidx.compose.runtime.*
import androidx.core.content.ContextCompat
import androidx.navigation.NavHostController
import androidx.navigation.compose.NavHost
import androidx.navigation.compose.composable
import androidx.navigation.compose.rememberNavController
import kendro.kpu.cilacap.doku.ui.screens.*
import kendro.kpu.cilacap.doku.ui.theme.DokuTheme

class MainActivity : ComponentActivity() {

    private var pendingOpenUrl by mutableStateOf<String?>(null)

    private val notifPermissionLauncher = registerForActivityResult(
        ActivityResultContracts.RequestPermission()
    ) { }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        requestNotificationPermission()
        pendingOpenUrl = intent?.getStringExtra("open_url")

        setContent {
            DokuTheme {
                val app = application as DokuApplication
                val token by app.sessionManager.tokenFlow.collectAsState(initial = "LOADING")
                val navController = rememberNavController()

                if (token != "LOADING") {
                    val startDest = if (token.isNullOrBlank()) "login" else "home"

                    LaunchedEffect(pendingOpenUrl, token) {
                        val url = pendingOpenUrl
                        if (!url.isNullOrBlank() && !token.isNullOrBlank()) {
                            pendingOpenUrl = null
                            navigateByOpenUrl(navController, url)
                        }
                    }

                    NavHost(navController = navController, startDestination = startDest) {
                        composable("login") {
                            LoginScreen(
                                onLoginSuccess = {
                                    navController.navigate("home") {
                                        popUpTo("login") { inclusive = true }
                                    }
                                }
                            )
                        }
                        composable("home") {
                            HomeScreen(
                                onNavigate = { route -> navController.navigate(route) },
                                onLoggedOut = {
                                    navController.navigate("login") {
                                        popUpTo("home") { inclusive = true }
                                    }
                                }
                            )
                        }
                        composable("notifikasi") {
                            NotifikasiScreen(
                                onBack = { navController.popBackStack() },
                                onOpenUrl = { url -> navigateByOpenUrl(navController, url) }
                            )
                        }
                        composable("absensi") {
                            AbsensiScreen(onBack = { navController.popBackStack() })
                        }
                        composable("cuti") {
                            CutiScreen(onBack = { navController.popBackStack() })
                        }
                        composable("surat") {
                            SuratScreen(onBack = { navController.popBackStack() })
                        }
                        composable("surat/{id}") { backStackEntry ->
                            val id = backStackEntry.arguments?.getString("id")?.toIntOrNull()
                            SuratScreen(initialSuratId = id, onBack = { navController.popBackStack() })
                        }
                        composable("agenda") {
                            AgendaPiketScreen(onBack = { navController.popBackStack() })
                        }
                    }
                }
            }
        }
    }

    override fun onNewIntent(intent: Intent) {
        super.onNewIntent(intent)
        pendingOpenUrl = intent.getStringExtra("open_url")
    }

    private fun requestNotificationPermission() {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
            if (ContextCompat.checkSelfPermission(this, Manifest.permission.POST_NOTIFICATIONS)
                != PackageManager.PERMISSION_GRANTED
            ) {
                notifPermissionLauncher.launch(Manifest.permission.POST_NOTIFICATIONS)
            }
        }
    }

    private fun navigateByOpenUrl(navController: NavHostController, openUrl: String?) {
        val url = openUrl?.trim().orEmpty()
        when {
            url.contains("suratmasuk/detil/") -> {
                val id = url.substringAfter("suratmasuk/detil/").substringBefore("/").toIntOrNull()
                if (id != null) navController.navigate("surat/$id") else navController.navigate("surat")
            }
            url.contains("disposisi") || url.contains("suratmasuk") -> navController.navigate("surat")
            url.contains("cuti") -> navController.navigate("cuti")
            url.contains("absensi") || url.contains("perangkat") -> navController.navigate("absensi")
            url.contains("agenda") || url.contains("piket") -> navController.navigate("agenda")
            else -> navController.navigate("notifikasi")
        }
    }
}
