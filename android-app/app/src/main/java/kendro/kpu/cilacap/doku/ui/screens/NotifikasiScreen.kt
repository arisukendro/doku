package kendro.kpu.cilacap.doku.ui.screens

import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.filled.DoneAll
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import kendro.kpu.cilacap.doku.DokuApplication
import kendro.kpu.cilacap.doku.data.remote.NotifItem
import kotlinx.coroutines.launch

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun NotifikasiScreen(
    onBack: () -> Unit,
    onOpenUrl: (String?) -> Unit
) {
    val app = LocalContext.current.applicationContext as DokuApplication
    val scope = rememberCoroutineScope()

    var onlyUnread by remember { mutableStateOf(false) }
    var items by remember { mutableStateOf<List<NotifItem>>(emptyList()) }
    var loading by remember { mutableStateOf(true) }

    fun load() {
        scope.launch {
            loading = true
            runCatching {
                val res = app.apiService.getNotifikasi(filter = if (onlyUnread) "unread" else null, page = 1)
                items = res.data?.items ?: emptyList()
            }
            loading = false
        }
    }

    LaunchedEffect(onlyUnread) { load() }

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text("Notifikasi") },
                navigationIcon = {
                    IconButton(onClick = onBack) {
                        Icon(Icons.AutoMirrored.Filled.ArrowBack, contentDescription = "Kembali")
                    }
                },
                actions = {
                    IconButton(onClick = {
                        scope.launch {
                            runCatching { app.apiService.markAllNotifRead() }
                            load()
                        }
                    }) {
                        Icon(Icons.Default.DoneAll, contentDescription = "Tandai Semua Dibaca")
                    }
                }
            )
        }
    ) { padding ->
        Column(modifier = Modifier.fillMaxSize().padding(padding)) {
            Row(modifier = Modifier.padding(horizontal = 16.dp, vertical = 8.dp), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                FilterChip(selected = !onlyUnread, onClick = { onlyUnread = false }, label = { Text("Semua") })
                FilterChip(selected = onlyUnread, onClick = { onlyUnread = true }, label = { Text("Belum Dibaca") })
            }

            if (loading) {
                LinearProgressIndicator(modifier = Modifier.fillMaxWidth())
            }

            LazyColumn(
                contentPadding = PaddingValues(16.dp),
                verticalArrangement = Arrangement.spacedBy(10.dp)
            ) {
                items(items) { notif ->
                    val isUnread = notif.readAt.isNullOrBlank()
                    Card(
                        colors = CardDefaults.cardColors(
                            containerColor = if (isUnread) MaterialTheme.colorScheme.primaryContainer.copy(alpha = 0.45f)
                            else MaterialTheme.colorScheme.surface
                        ),
                        modifier = Modifier
                            .fillMaxWidth()
                            .clickable {
                                scope.launch {
                                    if (isUnread) runCatching { app.apiService.markNotifRead(notif.id) }
                                    onOpenUrl(notif.openUrl)
                                }
                            }
                    ) {
                        Column(modifier = Modifier.padding(14.dp)) {
                            Text(
                                text = notif.judul,
                                fontWeight = if (isUnread) FontWeight.Bold else FontWeight.Medium,
                                style = MaterialTheme.typography.titleSmall
                            )
                            Spacer(modifier = Modifier.height(4.dp))
                            Text(text = notif.pesan, style = MaterialTheme.typography.bodySmall)
                            Spacer(modifier = Modifier.height(6.dp))
                            Text(
                                text = notif.createdAt,
                                style = MaterialTheme.typography.labelSmall,
                                color = MaterialTheme.colorScheme.onSurfaceVariant
                            )
                        }
                    }
                }
            }
        }
    }
}
