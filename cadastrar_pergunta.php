<form action="salvar_pergunta.php" method="POST">
    <label>Pergunta:</label><br>
    <input type="text" name="pergunta" required><br><br>

    <label>Tema:</label><br>
    <select name="tema" required>
        <option value="phishing">Phishing</option>
        <option value="ransomware">Ransomware</option>
        <option value="trojan">Trojan</option>
        <option value="rootkit">Rootkit</option>
        <option value="spyware">Spyware</option>
    </select><br><br>

    <label>Dificuldade:</label><br>
    <select name="dificuldade" required>
        <option value="facil">Fácil</option>
        <option value="medio">Médio</option>
        <option value="dificil">Difícil</option>
    </select><br><br>

    <label>Opções de resposta:</label><br>
    <input type="text" name="opcao1" placeholder="Opção 1" required>
    <input type="radio" name="correta" value="1" required> Correta<br>

    <input type="text" name="opcao2" placeholder="Opção 2" required>
    <input type="radio" name="correta" value="2" required> Correta<br>

    <input type="text" name="opcao3" placeholder="Opção 3" required>
    <input type="radio" name="correta" value="3" required> Correta<br>

    <input type="text" name="opcao4" placeholder="Opção 4" required>
    <input type="radio" name="correta" value="4" required> Correta<br><br>

    <button type="submit">Salvar Pergunta</button>
</form>
