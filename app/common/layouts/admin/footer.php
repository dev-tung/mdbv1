<?php if ($menu): ?>
	</main>
	</div>
</div>
<?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= asset('js/admin.js') ?>" defer></script>

  <?php if (View::js()): ?>
    <script type="module" src="<?= View::js() ?>"></script>
  <?php endif; ?>
</body>
</html>
