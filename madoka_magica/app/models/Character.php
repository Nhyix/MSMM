<?php
namespace App\Models;

/**
 * Entidad Character (Chica Mágica o Bruja del Laberinto)
 */
class Character {
    private ?int $id;
    private string $entityType;
    private string $magicalTitle;
    private string $realName;
    private string $soulGemColor;
    private string $arcEra;
    private int $karmicPotential;
    private int $soulCorruption;
    private string $contractWish;
    private string $weaponMagic;
    private string $witchDoppelName;
    private string $entityClass;
    private ?string $avatarImage;
    private string $status;
    private ?string $bio;
    private ?string $createdAt;
    private ?string $updatedAt;

    public function __construct(array $data = []) {
        $this->id = isset($data['id']) ? (int)$data['id'] : null;
        $rawType = trim($data['entity_type'] ?? 'puella_magi');
        $this->entityType = ($rawType === 'witch') ? 'witch' : 'puella_magi';
        $this->magicalTitle = trim($data['magical_title'] ?? '');
        $this->realName = trim($data['real_name'] ?? '');
        $this->soulGemColor = trim($data['soul_gem_color'] ?? 'Pink');
        $this->arcEra = trim($data['arc_era'] ?? 'Walpurgisnacht: Rising');
        $this->karmicPotential = isset($data['karmic_potential']) ? (int)$data['karmic_potential'] : 5000;
        $this->soulCorruption = isset($data['soul_corruption']) ? (int)$data['soul_corruption'] : ($this->entityType === 'witch' ? 100 : 15);
        $this->contractWish = trim($data['contract_wish'] ?? '');
        $this->weaponMagic = trim($data['weapon_magic'] ?? '');
        $this->witchDoppelName = trim($data['witch_doppel_name'] ?? 'Forma Oculta');
        $this->entityClass = trim($data['entity_class'] ?? ($this->entityType === 'witch' ? 'Bruja del Laberinto' : 'Puella Magi'));
        $this->avatarImage = !empty($data['avatar_image']) ? trim($data['avatar_image']) : null;
        $this->status = trim($data['status'] ?? ($this->entityType === 'witch' ? 'Witch Form' : 'Active'));
        $this->bio = !empty($data['bio']) ? trim($data['bio']) : null;
        $this->createdAt = $data['created_at'] ?? null;
        $this->updatedAt = $data['updated_at'] ?? null;
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getEntityType(): string { return $this->entityType; }
    public function getMagicalTitle(): string { return $this->magicalTitle; }
    public function getRealName(): string { return $this->realName; }
    public function getSoulGemColor(): string { return $this->soulGemColor; }
    public function getArcEra(): string { return $this->arcEra; }
    public function getKarmicPotential(): int { return $this->karmicPotential; }
    public function getSoulCorruption(): int { return $this->soulCorruption; }
    public function getContractWish(): string { return $this->contractWish; }
    public function getWeaponMagic(): string { return $this->weaponMagic; }
    public function getWitchDoppelName(): string { return $this->witchDoppelName; }
    public function getEntityClass(): string { return $this->entityClass; }
    public function getAvatarImage(): ?string { return $this->avatarImage; }
    public function getStatus(): string { return $this->status; }
    public function getBio(): ?string { return $this->bio; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function getUpdatedAt(): ?string { return $this->updatedAt; }

    // Setters
    public function setId(?int $id): self { $this->id = $id; return $this; }
    public function setEntityType(string $type): self { $this->entityType = ($type === 'witch') ? 'witch' : 'puella_magi'; return $this; }
    public function setMagicalTitle(string $title): self { $this->magicalTitle = trim($title); return $this; }
    public function setRealName(string $name): self { $this->realName = trim($name); return $this; }
    public function setSoulGemColor(string $color): self { $this->soulGemColor = trim($color); return $this; }
    public function setArcEra(string $arc): self { $this->arcEra = trim($arc); return $this; }
    public function setKarmicPotential(int $potential): self { $this->karmicPotential = $potential; return $this; }
    public function setSoulCorruption(int $corruption): self { $this->soulCorruption = $corruption; return $this; }
    public function setContractWish(string $wish): self { $this->contractWish = trim($wish); return $this; }
    public function setWeaponMagic(string $weapon): self { $this->weaponMagic = trim($weapon); return $this; }
    public function setWitchDoppelName(string $witch): self { $this->witchDoppelName = trim($witch); return $this; }
    public function setEntityClass(string $class): self { $this->entityClass = trim($class); return $this; }
    public function setAvatarImage(?string $image): self { $this->avatarImage = $image ? trim($image) : null; return $this; }
    public function setStatus(string $status): self { $this->status = trim($status); return $this; }
    public function setBio(?string $bio): self { $this->bio = $bio ? trim($bio) : null; return $this; }

    /**
     * Valida los datos de la Chica Mágica o Bruja
     */
    public function validate(): array {
        $errors = [];

        if (empty($this->magicalTitle)) {
            $errors[] = 'El Nombre o Título es obligatorio.';
        }
        if (empty($this->realName)) {
            $errors[] = 'El Nombre Real o Naturaleza de la Bruja es obligatorio.';
        }
        if ($this->karmicPotential < 0 || $this->karmicPotential > 999999) {
            $errors[] = 'El Potencial Kármico debe estar entre 0 y 999,999.';
        }
        if ($this->soulCorruption < 0 || $this->soulCorruption > 100) {
            $errors[] = 'El Nivel de Impureza debe estar entre 0% y 100%.';
        }
        if (empty($this->contractWish)) {
            $errors[] = 'Debes especificar el Deseo del Contrato o la Maldición del Laberinto.';
        }
        if (empty($this->weaponMagic)) {
            $errors[] = 'Debes indicar el Arma Mágica o Poder del Laberinto.';
        }

        return $errors;
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'entity_type' => $this->entityType,
            'magical_title' => $this->magicalTitle,
            'real_name' => $this->realName,
            'soul_gem_color' => $this->soulGemColor,
            'arc_era' => $this->arcEra,
            'karmic_potential' => $this->karmicPotential,
            'soul_corruption' => $this->soulCorruption,
            'contract_wish' => $this->contractWish,
            'weapon_magic' => $this->weaponMagic,
            'witch_doppel_name' => $this->witchDoppelName,
            'entity_class' => $this->entityClass,
            'avatar_image' => $this->avatarImage,
            'status' => $this->status,
            'bio' => $this->bio,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt
        ];
    }
}
