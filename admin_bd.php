<?php if ($es_ver && $conexion_exitosa && $pdo): ?>
    <div class="table-view-container">
        <div class="table-header-flex">
            <h2 class="table-title" style="font-family:'Playfair Display', serif;">
                Archivo: <?php echo ucfirst(str_replace('_', ' ', $nombre_tabla_real)); ?>
            </h2>
            <div style="display:flex; gap:10px;">
                <a href="?accion=formulario<?php echo htmlspecialchars($key_tabla); ?>" class="btn-submit" style="text-decoration:none;">+ Agregar Registro</a>
                <a href="index.php" class="btn-goth-action">← Volver a Portada</a>
            </div>
        </div>

        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM `$nombre_tabla_real` LIMIT 100");
            $registros = $stmt->fetchAll();

            if (count($registros) > 0):
                $columnas = array_keys($registros[0]);
        ?>
                <div style="overflow-x:auto;">
                    <table class="goth-table">
                        <thead>
                            <tr>
                                <?php foreach ($columnas as $col): ?>
                                    <th><?php echo htmlspecialchars(strtoupper(str_replace('_', ' ', $col))); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registros as $fila): ?>
                                <tr>
                                    <?php foreach ($fila as $valor): ?>
                                        <td><?php echo htmlspecialchars($valor ?? 'NULL'); ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="text-align:center; padding:20px; color:var(--dusty-denim);">No hay registros en esta tabla todavía.</p>
            <?php endif;
        } catch (PDOException $e) {
            echo "<div class='alert-error'>Error al consultar tabla: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
        ?>
    </div>

<?php elseif ($es_formulario && $conexion_exitosa && $pdo): ?>
    <div class="table-view-container">
        <div class="table-header-flex">
            <h2 class="table-title" style="font-family:'Playfair Display', serif;">
                Nuevo Registro: <?php echo ucfirst(str_replace('_', ' ', $nombre_tabla_real)); ?>
            </h2>
            <div style="display:flex; gap:10px;">
                <a href="?accion=ver<?php echo htmlspecialchars($key_tabla); ?>" class="btn-goth-action">Ver Registros</a>
                <a href="index.php" class="btn-goth-action">Portada</a>
            </div>
        </div>

        <form method="POST" action="" class="goth-form">
            <input type="hidden" name="target_table" value="<?php echo htmlspecialchars($key_tabla); ?>">
            <input type="hidden" name="guardar_registro" value="1">

            <?php
            try {
                $stmt_desc = $pdo->query("DESCRIBE `$nombre_tabla_real`");
                foreach ($stmt_desc->fetchAll() as $campo):
                    $nombre_campo = $campo['Field'];
                    $tipo_campo = $campo['Type'];
                    $es_primary_auto = ($campo['Key'] === 'PRI' && strpos($campo['Extra'], 'auto_increment') !== false);
                    if ($es_primary_auto) continue;

                    $label = ucfirst(str_replace('_', ' ', $nombre_campo));
                    $input_type = "text";
                    if (strpos($tipo_campo, 'int') !== false || strpos($tipo_campo, 'decimal') !== false) {
                        $input_type = "number";
                    } elseif (strpos($tipo_campo, 'datetime') !== false) {
                        $input_type = "datetime-local";
                    } elseif (strpos($tipo_campo, 'date') !== false) {
                        $input_type = "date";
                    } elseif (strpos($tipo_campo, 'time') !== false) {
                        $input_type = "time";
                    }
            ?>
                    <div class="form-group">
                        <label for="<?php echo $nombre_campo; ?>"><?php echo $label; ?>:</label>
                        <?php if (strpos($tipo_campo, 'text') !== false): ?>
                            <textarea name="<?php echo $nombre_campo; ?>" class="form-input" rows="3" required></textarea>
                        <?php else: ?>
                            <input type="<?php echo $input_type; ?>" name="<?php echo $nombre_campo; ?>" class="form-input" <?php if ($input_type === 'number') echo 'step="any"'; ?> required>
                        <?php endif; ?>
                    </div>
            <?php
                endforeach;
            } catch (PDOException $e) {
                echo "<div class='alert-error'>Error al generar formulario: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
            ?>

            <div style="grid-column: 1 / -1; text-align:center; margin-top:12px;">
                <button type="submit" class="btn-submit">Guardar en Base de Datos</button>
            </div>
        </form>
    </div>
<?php endif; ?>