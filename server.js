import express from "express";
import mysql from "mysql2";
import cors from "cors";

const app = express();
app.use(express.json());

// ===================================================================
//  CONFIGURAÇÃO DO CORS (Versão Aberta e Simples)
// ===================================================================
app.use(cors());
// ===================================================================

// Conexão com o MySQL
const db = mysql.createConnection({
  host: "localhost",
  user: "root",
  password: "joao24",
  database: "sistema_avaliacao",
});

db.connect((err) => {
  if (err) {
    console.error("--- ERRO AO CONECTAR AO MYSQL ---", err);
    return;
  }
  console.log("✅ MySQL conectado com sucesso!");
});

// ROTA: Enviar avaliação
app.post("/avaliar", (req, res) => {
  const { usuario_id, nota, comentario } = req.body;
  const sql = "INSERT INTO avaliacoes (usuario_id, nota, comentario) VALUES (?, ?, ?)";
  db.query(sql, [usuario_id, nota, comentario], (err, result) => {
    if (err) {
      console.error("Erro ao inserir:", err);
      return res.status(500).send("Erro ao inserir");
    }
    // IMPORTANTE: Adicione um log aqui para vermos no terminal!
    console.log(`✅ Avaliação para o usuário ${usuario_id} registrada com sucesso!`);
    res.status(201).send("Avaliação registrada!");
  });
});

// ROTA: Listar avaliações
app.get("/avaliacoes", (req, res) => {
  const sql = "SELECT * FROM avaliacoes ORDER BY id DESC";
  db.query(sql, (err, results) => {
    if (err) {
      console.error("Erro ao buscar:", err);
      return res.status(500).send("Erro ao buscar");
    }
    res.json(results);
  });
});

app.listen(3000, () => {
  console.log("🚀 Servidor rodando em http://localhost:3000" );
});
