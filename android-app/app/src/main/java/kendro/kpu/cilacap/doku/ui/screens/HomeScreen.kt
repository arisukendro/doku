package kendro.kpu.cilacap.doku.ui.screens

import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.grid.GridCells
import androidx.compose.foundation.lazy.grid.LazyVerticalGrid
import androidx.compose.foundation.lazy.grid.items
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.*
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.vector.ImageVector
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import kendro.kpu.cilacap.doku.DokuApplication
import kendro.kpu.cilacap.doku.data.remote.AbsensiStatusData
import kotlinx.coroutines.launch

private data class MenuShortcut(
    val title: String,
    val subtitle: String,
    val icon: ImageVector,
    val route: String
)

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun HomeScreen(
    onNavigate: (String) -> Unit,
    onLoggedOut: () -> Unit
) {
    val context = LocalContext.current
    val app = context.applicationContext as DokuApplication
    val scope = rememberCoroutineScope()

    val userName by app.sessionManager.userNameFlow.collectAsState(initial = "Pegawai")
    val unitKerja by app.sessionManager.unitFlow.collectAsState(initial = "")

    var absensiStatus by remember { mutableStateOf<AbsensiStatusData?>(null) }
    var unreadNotif by remember { mutableIntStateOf(0) }
    var refreshing by remember { mutableStateOf(true) }

    fun loadDashboard() {
        scope.launch {
            refreshing = true
            runCatching {
                val deviceId = app.sessionManager.getDeviceId()
                absensiStatus = app.apiService.getAbsensiStatus(deviceId).data
            }
            runCatching {
                unreadNotif = app.apiService.getNotifikasi(filter = "unread", page = 1).data?.unreadCount ?: 0
            }
            refreshing = false
        }
    }

    LaunchedEffect(Unit) { loadDashboard() }

    val shortcuts = listOf(
        MenuShortcut("Absensi", "Check-in/out & Riwayat", Icons.Default.Fingerprint, "absensi"),
        MenuShortcut("Notifikasi", "$unreadNotif belum dibaca", Icons.Default.Notifications, "notifikasi"),
        MenuShortcut("Cuti", "Pengajuan & Approval", Icons.Default.EventNote, "cuti"),
        MenuShortcut("Surat & Disposisi", "Surat masuk & teruskan", Icons.Default.Mail, "surat"),
        MenuShortcut("Agenda & Piket", "Jadwal kegiatan & piket", Icons.Default.CalendarMonth, "agenda")
    )

    Scaffold(
        topBar = {
            TopAppBar(
                title = {
                    Column {
                        Text("DOKU Mobile", fontWeight = FontWeight.Bold)
                        Text(
                            text = userName ?: "Pegawai",
                            style = MaterialTheme.typography.labelMedium
                        )
                    }
                },
                actions = {
                    IconButton(onClick = { loadDashboard() }) {
                        Icon(Icons.Default.Refresh, contentDescription = "Refresh")
                    }
                    IconButton(onClick = {
                        scope.launch {
                            runCatching { app.apiService.logout() }
                            app.sessionManager.clearSession()
                            onLoggedOut()
                        }
                    }) {
                        Icon(Icons.Default.Logout, contentDescription = "Logout")
                    }
                }
            )
        }
    ) { padding ->
        Column(
            modifier = Modifier
                .fillMaxSize()
                .padding(padding)
                .padding(16.dp)
        ) {
            Card(
                colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.primaryContainer),
                modifier = Modifier.fillMaxWidth()
            ) {
                Column(modifier = Modifier.padding(16.dp)) {
                    Text(
                        text = unitKerja?.ifBlank { "KPU Kabupaten Cilacap" } ?: "KPU Kabupaten Cilacap",
                        style = MaterialTheme.typography.labelMedium,
                        color = MaterialTheme.colorScheme.onPrimaryContainer
                    )
                    Spacer(modifier = Modifier.height(6.dp))
                    if (refreshing) {
                        LinearProgressIndicator(modifier = Modifier.fillMaxWidth())
                    } else {
                        val st = absensiStatus
                        Text(
                            text = if (st != null) {
                                "Absen Hari Ini (${st.tanggal}): Masuk ${st.jamMasuk ?: "-"} | Pulang ${st.jamPulang ?: "-"}"
                            } else {
                                "Status absensi belum dimuat"
                            },
                            style = MaterialTheme.typography.bodyMedium,
                            fontWeight = FontWeight.SemiBold,
                            color = MaterialTheme.colorScheme.onPrimaryContainer
                        )
                    }
                }
            }

            Spacer(modifier = Modifier.height(16.dp))
            Text("Menu Utama", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold)
            Spacer(modifier = Modifier.height(10.dp))

            LazyVerticalGrid(
                columns = GridCells.Fixed(2),
                horizontalArrangement = Arrangement.spacedBy(12.dp),
                verticalArrangement = Arrangement.spacedBy(12.dp),
                modifier = Modifier.fillMaxSize()
            ) {
                items(shortcuts) { item ->
                    Card(
                        modifier = Modifier
                            .fillMaxWidth()
                            .clickable { onNavigate(item.route) }
                    ) {
                        Column(
                            modifier = Modifier.padding(16.dp),
                            horizontalAlignment = Alignment.Start
                        ) {
                            Icon(
                                imageVector = item.icon,
                                contentDescription = null,
                                tint = MaterialTheme.colorScheme.primary,
                                modifier = Modifier.size(30.dp)
                            )
                            Spacer(modifier = Modifier.height(10.dp))
                            Text(item.title, fontWeight = FontWeight.Bold, style = MaterialTheme.typography.titleSmall)
                            Spacer(modifier = Modifier.height(4.dp))
                            Text(
                                item.subtitle,
                                style = MaterialTheme.typography.bodySmall,
                                color = MaterialTheme.colorScheme.onSurfaceVariant
                            )
                        }
                    }
                }
            }
        }
    }
}
