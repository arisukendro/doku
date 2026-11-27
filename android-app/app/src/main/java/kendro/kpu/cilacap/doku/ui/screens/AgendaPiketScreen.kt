package kendro.kpu.cilacap.doku.ui.screens

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import kendro.kpu.cilacap.doku.DokuApplication
import kendro.kpu.cilacap.doku.data.remote.AgendaItem
import kendro.kpu.cilacap.doku.data.remote.JadwalPiketItem
import kotlinx.coroutines.launch

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun AgendaPiketScreen(onBack: () -> Unit) {
    val app = LocalContext.current.applicationContext as DokuApplication
    val scope = rememberCoroutineScope()

    var tab by remember { mutableIntStateOf(0) }
    var agendaList by remember { mutableStateOf<List<AgendaItem>>(emptyList()) }
    var piketList by remember { mutableStateOf<List<JadwalPiketItem>>(emptyList()) }
    var loading by remember { mutableStateOf(true) }

    LaunchedEffect(Unit) {
        scope.launch {
            loading = true
            runCatching { agendaList = app.apiService.getAgenda().data ?: emptyList() }
            runCatching { piketList = app.apiService.getJadwalPiket().data?.items ?: emptyList() }
            loading = false
        }
    }

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text("Agenda & Jadwal Piket") },
                navigationIcon = {
                    IconButton(onClick = onBack) {
                        Icon(Icons.AutoMirrored.Filled.ArrowBack, contentDescription = "Kembali")
                    }
                }
            )
        }
    ) { padding ->
        Column(modifier = Modifier.fillMaxSize().padding(padding)) {
            TabRow(selectedTabIndex = tab) {
                Tab(selected = tab == 0, onClick = { tab = 0 }, text = { Text("Agenda Kegiatan") })
                Tab(selected = tab == 1, onClick = { tab = 1 }, text = { Text("Jadwal Piket") })
            }

            if (loading) LinearProgressIndicator(modifier = Modifier.fillMaxWidth())

            if (tab == 0) {
                LazyColumn(contentPadding = PaddingValues(16.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    items(agendaList) { item ->
                        Card(modifier = Modifier.fillMaxWidth()) {
                            Column(modifier = Modifier.padding(14.dp)) {
                                Text(item.judul, fontWeight = FontWeight.Bold)
                                Text("Tanggal: ${item.tanggal}", style = MaterialTheme.typography.labelMedium)
                                if (!item.catatan.isNullOrBlank()) {
                                    Text(item.catatan, style = MaterialTheme.typography.bodySmall)
                                }
                            }
                        }
                    }
                }
            } else {
                LazyColumn(contentPadding = PaddingValues(16.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    items(piketList) { item ->
                        Card(modifier = Modifier.fillMaxWidth()) {
                            Column(modifier = Modifier.padding(14.dp)) {
                                Text(item.namaPegawai ?: "Petugas Piket", fontWeight = FontWeight.Bold)
                                Text("${item.tanggal} | ${item.jenisPiket ?: "-"} (${item.shiftKey ?: "-"})")
                                if (!item.keterangan.isNullOrBlank()) {
                                    Text(item.keterangan, style = MaterialTheme.typography.bodySmall)
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
